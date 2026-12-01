<x-layout
    title="Blog - Studio Podologico AB | Dr. Bragagnolo Andrea"
    description="Articoli e approfondimenti su podologia, prevenzione, ortesi plantari e cura del piede a cura del Dr. Bragagnolo Andrea a Legnano."
    ogTitle="Blog - Studio Podologico AB | Podologo a Legnano"
    ogDescription="Approfondimenti su prevenzione e salute del piede a cura del Dr. Bragagnolo Andrea."
    ogImage="{{ Vite::asset('resources/images/logoAB.svg') }}"
    page="blog">
    <x-slot:schema>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "Blog - Studio Podologico AB",
            "description": "Articoli e approfondimenti su podologia, prevenzione, ortesi plantari e cura del piede.",
            "url": "{{ route('blog.index') }}"
        }
        </script>
    </x-slot:schema>
    <section class="container min-vh-100 py-5">
        <div class="pt-4">
            <h1 class="text-grey display-3 text-center title mb-2">Blog</h1>
            <p class="text-center opacity-75 mb-5">Approfondimenti su prevenzione, biomeccanica e salute del piede</p>

            @if ($posts->isEmpty())
                <div class="contatti-card text-center mx-auto" style="max-width: 560px;">
                    <p class="mb-0">Nessun articolo pubblicato al momento. Torna presto a trovarci!</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($posts as $post)
                        <div class="col-12 col-md-6 col-lg-4 d-flex">
                            <article class="blog-card w-100 d-flex flex-column justify-content-between">
                                <div>
                                    @if ($post->listing_image)
                                        <a href="{{ route('blog.show', $post->slug) }}" class="d-block mb-3" tabindex="-1" aria-hidden="true">
                                            <img
                                                src="{{ asset('storage/' . $post->listing_image) }}"
                                                alt=""
                                                class="blog-card-img"
                                                loading="lazy"
                                                decoding="async">
                                        </a>
                                    @endif
                                    <div class="small opacity-75 mb-1">
                                        {{ ($post->published_at ?? $post->created_at)->format('d/m/Y') }}
                                    </div>
                                    <h2 class="h4 fw-semibold mb-2">
                                        <a href="{{ route('blog.show', $post->slug) }}" class="link">{{ $post->title }}</a>
                                    </h2>
                                    @if ($post->listing_excerpt)
                                        <p class="fw-light mb-4">{{ $post->listing_excerpt }}</p>
                                    @endif
                                </div>
                                <div>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="btn-custom" aria-label="Leggi l'articolo: {{ $post->title }}">leggi articolo</a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $posts->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
</x-layout>
