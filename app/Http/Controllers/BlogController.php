<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\SiteSetting;

class BlogController extends Controller
{
    public function index()
    {
        abort_unless(SiteSetting::blogEnabled(), 404);

        $posts = Post::published()
            ->with('author')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(string $slug)
    {
        abort_unless(SiteSetting::blogEnabled(), 404);

        $post = Post::published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedPosts = $post->relatedPosts()
            ->published()
            ->orderByDesc('published_at')
            ->get();

        if ($relatedPosts->isEmpty()) {
            $relatedPosts = Post::published()
                ->where('id', '!=', $post->id)
                ->orderByDesc('published_at')
                ->limit(2)
                ->get();
        }

        return view('blog.show', compact('post', 'relatedPosts'));
    }
}
