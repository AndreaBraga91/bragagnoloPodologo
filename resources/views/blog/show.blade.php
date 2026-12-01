@php
    $heroImage = $post->detail_image ?: $post->listing_image;
    $ogImg = $heroImage ? asset('storage/' . $heroImage) : Vite::asset('resources/images/logoAB.svg');
    $metaDesc = $post->listing_excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->content), 155);
    $pubDate = ($post->published_at ?? $post->created_at)->toIso8601String();
@endphp

<x-layout
    title="{{ $post->title }} - Blog | Studio Podologico AB"
    description="{{ $metaDesc }}"
    ogTitle="{{ $post->title }}"
    ogDescription="{{ $metaDesc }}"
    ogImage="{{ $ogImg }}"
    ogType="article"
    page="blog-show">
    <x-slot:schema>
        <meta property="article:published_time" content="{{ $pubDate }}">
        <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}">
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BlogPosting",
            "headline": @json($post->title),
            "description": @json($metaDesc),
            "image": @json($ogImg),
            "datePublished": "{{ $pubDate }}",
            "dateModified": "{{ $post->updated_at->toIso8601String() }}",
            "author": {
                "@type": "Person",
                "name": "{{ $post->author?->name ?? 'Dr. Andrea Bragagnolo' }}"
            },
            "publisher": {
                "@type": "Organization",
                "name": "Studio Podologico AB - Dr. Bragagnolo Andrea"
            },
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "{{ route('blog.show', $post->slug) }}"
            }
        }
        </script>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                { "@type": "ListItem", "position": 1, "name": "Home", "item": "{{ url('/') }}" },
                { "@type": "ListItem", "position": 2, "name": "Blog", "item": "{{ route('blog.index') }}" },
                { "@type": "ListItem", "position": 3, "name": @json($post->title), "item": "{{ route('blog.show', $post->slug) }}" }
            ]
        }
        </script>
    </x-slot:schema>

    <article class="container min-vh-100 py-5">
        <div class="pt-4 mx-auto" style="max-width: 820px;">
            <a href="{{ route('blog.index') }}" class="back mb-3">&lt; torna al blog</a>

            <header class="mb-4">
                <div class="small opacity-75 mb-2">
                    Pubblicato il {{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}
                    @if ($post->author)
                        • {{ $post->author->name }}
                    @endif
                </div>
                <h1 class="display-5 fw-semibold text-grey">{{ $post->title }}</h1>
            </header>

            @if ($heroImage)
                <div class="mb-4">
                    <img
                        src="{{ asset('storage/' . $heroImage) }}"
                        alt="{{ $post->title }}"
                        class="blog-detail-img"
                        fetchpriority="high"
                        decoding="async">
                </div>
            @endif

            <div class="contatti-card blog-article-content mb-5">
                {!! $post->content !!}
            </div>

            <div class="text-center mb-5">
                <a href="/contatti" class="btn-custom">prenota una valutazione</a>
            </div>

            @if (isset($relatedPosts) && $relatedPosts->isNotEmpty())
                <section class="pt-4 border-top border-dark border-opacity-10">
                    <h2 class="h4 fw-semibold mb-3">Altri articoli dal blog</h2>
                    <div class="row g-3">
                        @foreach ($relatedPosts as $related)
                            <div class="col-12 col-md-6">
                                <a href="{{ route('blog.show', $related->slug) }}" class="blog-card d-block text-decoration-none text-grey h-100">
                                    <div class="small opacity-75 mb-1">{{ ($related->published_at ?? $related->created_at)->format('d/m/Y') }}</div>
                                    <div class="fw-semibold">{{ $related->title }}</div>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
</x-layout>
