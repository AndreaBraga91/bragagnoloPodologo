<x-layout
    title="Gestione Blog - Area Admin"
    description="Pannello di gestione articoli del blog."
    robots="noindex, nofollow"
    page="admin-blog">
    <section class="container min-vh-100 py-5">
        <div class="pt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h1 class="display-5 mb-1">Gestione Blog</h1>
                    <p class="mb-0 small opacity-75">Crea, programma e pubblica gli articoli dello Studio Podologico AB</p>
                </div>
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <a href="{{ route('admin.blog.create') }}" class="btn-custom">+ Nuovo Articolo</a>
                    @if ($blogEnabled)
                        <a href="{{ route('blog.index') }}" class="btn-custom" target="_blank">Vedi Blog</a>
                    @endif
                    <form method="POST" action="{{ route('admin.logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark rounded-pill px-3 py-2">Esci</button>
                    </form>
                </div>
            </div>

            @if (session('status'))
                <div class="alert alert-success py-2 px-3 rounded-4 mb-4">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Attiva / Disattiva sezione Blog dal sito -->
            <div class="contatti-card mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3 py-3 px-4">
                <div>
                    <div class="fw-semibold fs-5">
                        Visibilità sezione Blog sul sito:
                        <span class="badge rounded-pill {{ $blogEnabled ? 'bg-success' : 'bg-secondary' }} ms-1">
                            {{ $blogEnabled ? 'ATTIVA' : 'DISATTIVATA' }}
                        </span>
                    </div>
                    <div class="small opacity-75">
                        Quando è disattivata, il link "BLOG" sparisce dal menu e le pagine /blog restituiscono 404.
                    </div>
                </div>
                <form method="POST" action="{{ route('admin.blog.toggle') }}">
                    @csrf
                    <input type="hidden" name="blog_enabled" value="{{ $blogEnabled ? '0' : '1' }}">
                    <button type="submit" class="btn-custom">
                        {{ $blogEnabled ? 'Disattiva Blog' : 'Attiva Blog' }}
                    </button>
                </form>
            </div>

            <!-- Elenco articoli -->
            <div class="contatti-card p-3 p-md-4">
                @if ($posts->isEmpty())
                    <p class="text-center my-4">Nessun articolo presente. Crea il primo articolo cliccando su <strong>+ Nuovo Articolo</strong>.</p>
                @else
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="--bs-table-bg: transparent;">
                            <thead>
                                <tr>
                                    <th>Articolo</th>
                                    <th>Stato</th>
                                    <th>Pubblicazione</th>
                                    <th class="text-end">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($posts as $post)
                                    @php $label = $post->effectiveStatusLabel(); @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                @if ($post->listing_image)
                                                    <img src="{{ asset('storage/' . $post->listing_image) }}" alt="" style="width: 56px; height: 56px; object-fit: cover; border-radius: 10px;">
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $post->title }}</div>
                                                    <div class="small opacity-75">/blog/{{ $post->slug }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge rounded-pill {{ $label === 'Pubblicato' ? 'bg-success' : ($label === 'Programmato' ? 'bg-warning text-dark' : 'bg-secondary') }}">
                                                {{ $label }}
                                            </span>
                                        </td>
                                        <td class="small">
                                            {{ $post->published_at ? $post->published_at->format('d/m/Y H:i') : '—' }}
                                        </td>
                                        <td class="text-end">
                                            <div class="d-inline-flex flex-wrap gap-2 justify-content-end">
                                                @if ($post->isPubliclyVisible() && $blogEnabled)
                                                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="btn btn-sm btn-outline-dark rounded-pill">Apri</a>
                                                @endif
                                                @if (!$post->isPubliclyVisible())
                                                    <form method="POST" action="{{ route('admin.blog.publish', $post) }}" class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-success rounded-pill">Pubblica subito</button>
                                                    </form>
                                                @endif
                                                <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-dark rounded-pill">Modifica</a>
                                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="d-inline" onsubmit="return confirm('Eliminare definitivamente questo articolo?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">Elimina</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layout>
