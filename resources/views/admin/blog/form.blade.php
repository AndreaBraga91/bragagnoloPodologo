@php
    $isEdit = $post->exists;
@endphp

<x-layout
    title="{{ $isEdit ? 'Modifica Articolo' : 'Nuovo Articolo' }} - Area Admin"
    description="Editor articolo blog Studio Podologico AB."
    robots="noindex, nofollow"
    page="admin-blog-form">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        /* Font consigliati del sito dentro l'editor e nel contenuto */
        .ql-font-josefin { font-family: 'Josefin Sans', sans-serif; }
        .ql-font-georgia { font-family: Georgia, serif; }
        .ql-font-sans { font-family: system-ui, -apple-system, sans-serif; }
        .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="josefin"]::before,
        .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="josefin"]::before {
            content: 'Josefin Sans (Sito)';
            font-family: 'Josefin Sans', sans-serif;
        }
        .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="georgia"]::before,
        .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="georgia"]::before {
            content: 'Georgia';
            font-family: Georgia, serif;
        }
        .ql-snow .ql-picker.ql-font .ql-picker-label[data-value="sans"]::before,
        .ql-snow .ql-picker.ql-font .ql-picker-item[data-value="sans"]::before {
            content: 'System Sans';
            font-family: system-ui, sans-serif;
        }
        .ql-container.ql-snow {
            background: rgba(255, 255, 255, 0.72);
            border-bottom-left-radius: 14px;
            border-bottom-right-radius: 14px;
            min-height: 340px;
            font-family: 'Josefin Sans', sans-serif;
            font-size: 1.05rem;
        }
        .ql-toolbar.ql-snow {
            background: rgba(255, 255, 255, 0.85);
            border-top-left-radius: 14px;
            border-top-right-radius: 14px;
        }
    </style>

    <section class="container min-vh-100 py-5">
        <div class="pt-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <a href="{{ route('admin.blog.index') }}" class="back">&lt; torna alla gestione blog</a>
                <h1 class="display-6 mb-0">{{ $isEdit ? 'Modifica Articolo' : 'Nuovo Articolo' }}</h1>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger rounded-4 mb-4">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="post-form" method="POST" action="{{ $isEdit ? route('admin.blog.update', $post) : route('admin.blog.store') }}" enctype="multipart/form-data">
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="row g-4">
                    <div class="col-12 col-lg-8">
                        <div class="contatti-card mb-4">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">Titolo articolo *</label>
                                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="form-control form-control-lg" required>
                            </div>

                            <div class="mb-3">
                                <label for="slug" class="form-label fw-semibold">Slug URL <span class="small fw-normal opacity-75">(lascia vuoto per generarlo dal titolo)</span></label>
                                <input type="text" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" class="form-control" placeholder="es. prevenzione-fascite-plantare">
                            </div>

                            <div class="mb-3">
                                <label for="listing_excerpt" class="form-label fw-semibold">Testo per il Listing del Blog <span class="small fw-normal opacity-75">(riassunto mostrato nella scheda elenco)</span></label>
                                <textarea id="listing_excerpt" name="listing_excerpt" rows="3" class="form-control" maxlength="600">{{ old('listing_excerpt', $post->listing_excerpt) }}</textarea>
                            </div>

                            <div class="mb-2">
                                <label class="form-label fw-semibold">Contenuto dell'articolo * <span class="small fw-normal opacity-75">(font consigliato: Josefin Sans)</span></label>
                                <div id="quill-editor">{!! old('content', $post->content) !!}</div>
                                <textarea id="content-input" name="content" class="d-none">{{ old('content', $post->content) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-4">
                        <!-- Immagini Listing & Dettaglio -->
                        <div class="contatti-card mb-4">
                            <h2 class="h5 fw-semibold mb-3">Immagini</h2>

                            <div class="mb-4">
                                <label for="listing_image" class="form-label fw-semibold">Immagine per il Listing</label>
                                @if ($post->listing_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $post->listing_image) }}" alt="Anteprima listing" class="img-fluid rounded-3" style="max-height: 140px; object-fit: cover;">
                                    </div>
                                @endif
                                <input type="file" id="listing_image" name="listing_image" accept="image/*" class="form-control">
                                <div class="form-text">Mostrata nella griglia di /blog.</div>
                            </div>

                            <div>
                                <label for="detail_image" class="form-label fw-semibold">Immagine per il Dettaglio articolo</label>
                                @if ($post->detail_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $post->detail_image) }}" alt="Anteprima dettaglio" class="img-fluid rounded-3" style="max-height: 140px; object-fit: cover;">
                                    </div>
                                @endif
                                <input type="file" id="detail_image" name="detail_image" accept="image/*" class="form-control">
                                <div class="form-text">Mostrata in apertura dell'articolo singolo.</div>
                            </div>
                        </div>

                        <!-- Articoli correlati -->
                        <div class="contatti-card mb-4">
                            <h2 class="h5 fw-semibold mb-2">Articoli correlati</h2>
                            <p class="small opacity-75 mb-3">
                                Scegli quali articoli mostrare in fondo alla pagina. Se non selezioni nulla, verranno mostrati automaticamente gli ultimi 2 pubblicati.
                            </p>
                            @php
                                $selectedRelated = collect(old('related_posts', $post->exists ? $post->relatedPosts->pluck('id')->all() : []));
                            @endphp
                            @if ($availablePosts->isEmpty())
                                <div class="small opacity-75">Nessun altro articolo disponibile.</div>
                            @else
                                <div class="d-flex flex-column gap-2" style="max-height: 220px; overflow-y: auto;">
                                    @foreach ($availablePosts as $item)
                                        <label class="form-check d-flex align-items-start gap-2 mb-0" style="cursor: pointer;">
                                            <input
                                                type="checkbox"
                                                name="related_posts[]"
                                                value="{{ $item->id }}"
                                                class="form-check-input mt-1"
                                                {{ $selectedRelated->contains($item->id) ? 'checked' : '' }}>
                                            <span class="small">
                                                {{ $item->title }}
                                                <span class="opacity-75">({{ $item->effectiveStatusLabel() }})</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Pubblicazione / Schedulazione -->
                        <div class="contatti-card">
                            <h2 class="h5 fw-semibold mb-3">Pubblicazione</h2>

                            <div class="mb-3">
                                <label for="published_at" class="form-label fw-semibold">Data e ora di pubblicazione (per schedulare)</label>
                                <input
                                    type="datetime-local"
                                    id="published_at"
                                    name="published_at"
                                    value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d\TH:i') : '') }}"
                                    class="form-control">
                            </div>

                            <input type="hidden" id="publish-action" name="action" value="draft">

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn-custom text-center" onclick="document.getElementById('publish-action').value='publish_now'">
                                    Pubblica subito
                                </button>
                                <button type="submit" class="btn btn-dark rounded-pill py-2" onclick="document.getElementById('publish-action').value='schedule'">
                                    Schedula pubblicazione
                                </button>
                                <button type="submit" class="btn btn-outline-dark rounded-pill py-2" onclick="document.getElementById('publish-action').value='draft'">
                                    Salva come bozza
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const Font = Quill.import('formats/font');
            Font.whitelist = ['josefin', 'georgia', 'sans'];
            Quill.register(Font, true);

            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                placeholder: 'Scrivi qui il contenuto dell’articolo...',
                modules: {
                    toolbar: {
                        container: [
                            [{ 'header': [2, 3, false] }],
                            [{ 'font': ['josefin', 'georgia', 'sans'] }],
                            ['bold', 'italic', 'underline', 'strike'],
                            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                            [{ 'align': [] }],
                            ['blockquote', 'link', 'image'],
                            ['clean']
                        ],
                        handlers: {
                            image: function () {
                                const input = document.createElement('input');
                                input.setAttribute('type', 'file');
                                input.setAttribute('accept', 'image/*');
                                input.click();

                                input.onchange = async () => {
                                    const file = input.files[0];
                                    if (!file) return;

                                    const formData = new FormData();
                                    formData.append('image', file);

                                    const res = await fetch("{{ route('admin.blog.upload-image') }}", {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                                            'Accept': 'application/json'
                                        },
                                        body: formData
                                    });

                                    if (res.ok) {
                                        const data = await res.json();
                                        const range = quill.getSelection(true);
                                        quill.insertEmbed(range.index, 'image', data.url);
                                    } else {
                                        alert('Errore durante il caricamento dell’immagine.');
                                    }
                                };
                            }
                        }
                    }
                }
            });

            // Imposta Josefin Sans come font predefinito se vuoto
            if (!quill.getText().trim()) {
                quill.format('font', 'josefin');
            }

            document.getElementById('post-form').addEventListener('submit', () => {
                document.getElementById('content-input').value = quill.root.innerHTML;
            });
        });
    </script>
</x-layout>
