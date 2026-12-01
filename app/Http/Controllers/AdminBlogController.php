<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminBlogController extends Controller
{
    public function index()
    {
        $posts = Post::with('author')
            ->orderByDesc('updated_at')
            ->get();
        $blogEnabled = SiteSetting::blogEnabled();

        return view('admin.blog.index', compact('posts', 'blogEnabled'));
    }

    public function toggleBlog(Request $request)
    {
        $enabled = $request->boolean('blog_enabled');
        SiteSetting::setBool('blog_enabled', $enabled);

        return back()->with('status', $enabled
            ? 'Sezione Blog attivata sul sito.'
            : 'Sezione Blog disattivata sul sito.');
    }

    public function create()
    {
        $availablePosts = Post::orderByDesc('updated_at')->get(['id', 'title', 'status', 'published_at']);

        return view('admin.blog.form', [
            'post' => new Post(),
            'availablePosts' => $availablePosts,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePost($request);
        $relatedIds = $data['related_posts'] ?? [];
        unset($data['related_posts']);

        $data['user_id'] = auth()->id();
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);

        if ($request->hasFile('listing_image')) {
            $data['listing_image'] = $request->file('listing_image')->store('blog/listings', 'public');
        }
        if ($request->hasFile('detail_image')) {
            $data['detail_image'] = $request->file('detail_image')->store('blog/details', 'public');
        }

        $this->applyPublishState($data, $request);

        $post = Post::create($data);
        $post->relatedPosts()->sync(array_filter($relatedIds, fn ($id) => (int) $id !== $post->id));

        return redirect()->route('admin.blog.index')->with('status', 'Articolo creato con successo.');
    }

    public function edit(Post $post)
    {
        $post->load('relatedPosts:id');
        $availablePosts = Post::where('id', '!=', $post->id)
            ->orderByDesc('updated_at')
            ->get(['id', 'title', 'status', 'published_at']);

        return view('admin.blog.form', compact('post', 'availablePosts'));
    }

    public function update(Request $request, Post $post)
    {
        $data = $this->validatePost($request, $post->id);
        $relatedIds = $data['related_posts'] ?? [];
        unset($data['related_posts']);

        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $post->id);

        if ($request->hasFile('listing_image')) {
            if ($post->listing_image) {
                Storage::disk('public')->delete($post->listing_image);
            }
            $data['listing_image'] = $request->file('listing_image')->store('blog/listings', 'public');
        }
        if ($request->hasFile('detail_image')) {
            if ($post->detail_image) {
                Storage::disk('public')->delete($post->detail_image);
            }
            $data['detail_image'] = $request->file('detail_image')->store('blog/details', 'public');
        }

        $this->applyPublishState($data, $request, $post);

        $post->update($data);
        $post->relatedPosts()->sync(array_filter($relatedIds, fn ($id) => (int) $id !== $post->id));

        return redirect()->route('admin.blog.index')->with('status', 'Articolo aggiornato con successo.');
    }

    public function publishNow(Post $post)
    {
        $post->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return back()->with('status', 'Articolo pubblicato immediatamente.');
    }

    public function destroy(Post $post)
    {
        if ($post->listing_image) {
            Storage::disk('public')->delete($post->listing_image);
        }
        if ($post->detail_image) {
            Storage::disk('public')->delete($post->detail_image);
        }
        $post->delete();

        return back()->with('status', 'Articolo eliminato.');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ]);

        $path = $request->file('image')->store('blog/content', 'public');

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    }

    private function validatePost(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'listing_excerpt' => ['nullable', 'string', 'max:600'],
            'listing_image' => ['nullable', 'image', 'max:5120'],
            'detail_image' => ['nullable', 'image', 'max:5120'],
            'content' => ['required', 'string'],
            'action' => ['required', 'in:draft,publish_now,schedule'],
            'published_at' => ['nullable', 'date', 'required_if:action,schedule'],
            'related_posts' => ['nullable', 'array'],
            'related_posts.*' => ['integer', 'exists:posts,id'],
        ]);
    }

    private function applyPublishState(array &$data, Request $request, ?Post $existing = null): void
    {
        $action = $request->input('action');
        unset($data['action']);

        if ($action === 'publish_now') {
            $data['status'] = 'published';
            $data['published_at'] = $existing?->published_at && $existing->status === 'published'
                ? $existing->published_at
                : now();
        } elseif ($action === 'schedule') {
            $data['status'] = 'scheduled';
            $data['published_at'] = $request->date('published_at');
        } else {
            $data['status'] = 'draft';
            $data['published_at'] = null;
        }
    }

    private function uniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'articolo';
        $slug = $base;
        $i = 2;

        while (
            Post::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
