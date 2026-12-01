<x-layout
    title="Patologie del Piede - Studio Podologico AB | Podologo a Legnano"
    description="Esplora le principali patologie del piede trattate dal Dr. Bragagnolo Andrea. Informazioni dettagliate su diagnosi e trattamenti podologici specializzati."
    ogTitle="Patologie del Piede - Studio Podologico AB | Podologo a Legnano"
    ogDescription="Scopri le patologie del piede trattate nel nostro studio podologico. Informazioni complete su sintomi, diagnosi e trattamenti disponibili."
    ogImage="{{ Vite::asset('resources/images/logoAB.svg') }}"
    page="patologie">
    <section class="container min-vh-100 py-5 d-flex flex-column justify-content-center">
        <h1 class="text-grey display-3 text-center title mb-3 mt-4">Patologie</h1>

        <div class="pathology-pills-wrap mb-4">
            <div class="pathology-pills" role="group" aria-label="Elenco delle patologie">
                @foreach ($patologie as $patologia)
                    @php $slug = basename($patologia['url']); @endphp
                    <button
                        type="button"
                        class="pathology-pill{{ $loop->first ? ' active' : '' }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                        data-slug="{{ $slug }}">
                        {{ $patologia['name'] }}
                    </button>
                @endforeach
            </div>
            <button type="button" class="pills-scroll-hint d-lg-none" aria-label="Scorri le patologie">
                <span aria-hidden="true">&rsaquo;</span>
            </button>
            <div class="pills-swipe-label d-lg-none text-grey" aria-hidden="true">Scorri per tutte le patologie &rarr;</div>
        </div>

        <div class="row align-items-stretch gx-4 gx-lg-5 gy-4 mt-1">
            <div class="col-12 col-lg-6 d-flex">
                <div class="foot-3d-wrapper w-100">
                    <div id="foot-3d-loading" class="foot-3d-loading">
                        <img src="{{ Vite::asset('resources/images/logoAB.svg') }}" alt="" class="foot-3d-loader-logo">
                        <div class="home-loader-bar"><span></span></div>
                        <span class="small text-grey opacity-75">Caricamento modello 3D...</span>
                    </div>
                    <div id="foot-3d-hover-badge" class="foot-3d-hover-badge d-none" aria-hidden="true"></div>
                    <div id="foot-3d-canvas" class="foot-3d-canvas is-loading" role="region" aria-label="Modello 3D interattivo dello scheletro del piede"></div>
                    <div class="foot-3d-hint text-grey">Trascina per ruotare • Clicca su un osso</div>
                </div>
            </div>
            <div class="col-12 col-lg-6 d-flex">
                @php $first = $patologie[0]; @endphp
                <div class="pathology-preview-card w-100 d-flex flex-column justify-content-between" aria-live="polite">
                    <div>
                        <h2 id="pathology-preview-title" class="display-6 mb-3">{{ $first['name'] }}</h2>
                        <p id="pathology-preview-desc" class="fw-light mb-4">{{ $first['desc'] }}</p>
                    </div>
                    <div>
                        <a id="pathology-preview-link" href="{{ $first['url'] }}" class="btn-custom" aria-label="Scopri di più su {{ $first['name'] }}">
                            scopri di più
                        </a>
                    </div>
                </div>

                @foreach ($patologie as $patologia)
                    @php $slug = basename($patologia['url']); @endphp
                    <div
                        class="d-none pathology-data"
                        data-slug="{{ $slug }}"
                        data-name="{{ $patologia['name'] }}"
                        data-url="{{ $patologia['url'] }}"
                        data-img="{{ Vite::asset('resources/images/' . $patologia['img']) }}"
                        data-desc="{{ $patologia['desc'] }}">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
