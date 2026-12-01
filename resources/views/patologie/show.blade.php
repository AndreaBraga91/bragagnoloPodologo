<x-layout
    title="{{ $patologie[$name]['name'] }} - Studio Podologico AB | Podologo a Legnano"
    description="{{ $patologie[$name]['meta_desc'] }}"
    ogTitle="{{ $patologie[$name]['name'] }} - Studio Podologico AB | Podologo a Legnano"
    ogDescription="{{ $patologie[$name]['meta_desc'] }}"
    ogImage="{{ Vite::asset('resources/images/' . $patologie[$name]['img']) }}"
    page="patologie-show">
    <x-slot:schema>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "MedicalCondition",
            "name": "{{ $patologie[$name]['name'] }}",
            "associatedAnatomy": {
                "@type": "AnatomicalStructure",
                "name": "Piede"
            },
            "cause": {
                "@type": "MedicalCause",
                "name": @json(trim(preg_replace('/\s+/', ' ', $patologie[$name]['cause'])))
            },
            "signOrSymptom": {
                "@type": "MedicalSymptom",
                "name": @json(trim(preg_replace('/\s+/', ' ', $patologie[$name]['sintomi'])))
            },
            "possibleTreatment": {
                "@type": "MedicalTherapy",
                "name": @json(trim(preg_replace('/\s+/', ' ', $patologie[$name]['cura'])))
            }
        }
        </script>
        <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ url('/') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Patologie",
                    "item": "{{ url('/patologie') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 3,
                    "name": "{{ $patologie[$name]['name'] }}",
                    "item": "{{ url('/patologie/' . $name) }}"
                }
            ]
        }
        </script>
    </x-slot:schema>
    <section class="container min-vh-100 py-5 d-flex flex-column justify-content-center">
        <div class="pt-4 mb-3">
            <a class="back" href="/patologie" aria-label="Torna alla pagina delle patologie">&larr; torna alle patologie</a>
        </div>

        <div class="pathology-pills-wrap mb-4">
            <div class="pathology-pills" aria-label="Altre patologie">
                @foreach ($patologie as $slug => $item)
                    <a
                        href="/patologie/{{ $slug }}"
                        data-slug="{{ $slug }}"
                        class="pathology-pill text-decoration-none{{ $slug === $name ? ' active' : '' }}">
                        {{ $item['name'] }}
                    </a>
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
                    <div id="foot-3d-anatomy-label" class="foot-3d-anatomy-label d-none"></div>
                    <div id="foot-3d-hover-badge" class="foot-3d-hover-badge foot-3d-hover-badge-right d-none" aria-hidden="true"></div>
                    <div
                        id="foot-3d-canvas"
                        class="foot-3d-canvas is-loading"
                        role="region"
                        data-initial-slug="{{ $name }}"
                        aria-label="Modello 3D interattivo di {{ $patologie[$name]['name'] }}">
                    </div>
                    <div class="foot-3d-hint text-grey">Trascina per ruotare • Clicca un’altra zona per cambiare patologia</div>
                </div>
            </div>

            <div class="col-12 col-lg-6 d-flex">
                <div class="contatti-card patologia-detail-card w-100 d-flex flex-column justify-content-between">
                    <div>
                        <h1 class="display-5 title1 mb-4">{{ $patologie[$name]['name'] }}</h1>

                        <div class="accordion1">
                            <div class="accordion1-item">
                                <button id="accordion1-button-1" aria-expanded="true" aria-label="Mostra le cause di {{ $patologie[$name]['name'] }}">
                                    <span class="accordion1-title">Cause</span>
                                    <span class="icon" aria-hidden="true"></span>
                                </button>
                                <div class="accordion1-content">
                                    <p>{{ $patologie[$name]['cause'] }}</p>
                                </div>
                            </div>
                            <div class="accordion1-item">
                                <button id="accordion1-button-2" aria-expanded="false" aria-label="Mostra i sintomi di {{ $patologie[$name]['name'] }}">
                                    <span class="accordion1-title">Sintomi</span>
                                    <span class="icon" aria-hidden="true"></span>
                                </button>
                                <div class="accordion1-content">
                                    <p>{{ $patologie[$name]['sintomi'] }}</p>
                                </div>
                            </div>
                            <div class="accordion1-item">
                                <button id="accordion1-button-3" aria-expanded="false" aria-label="Mostra le terapie per {{ $patologie[$name]['name'] }}">
                                    <span class="accordion1-title">Terapie</span>
                                    <span class="icon" aria-hidden="true"></span>
                                </button>
                                <div class="accordion1-content">
                                    <p>{{ $patologie[$name]['cura'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-2">
                        <a href="/contatti" class="btn-custom" aria-label="Prenota una valutazione per {{ $patologie[$name]['name'] }}">
                            prenota una valutazione
                        </a>
                    </div>
                </div>

                @foreach ($patologie as $slug => $item)
                    <div
                        class="d-none pathology-data"
                        data-slug="{{ $slug }}"
                        data-name="{{ $item['name'] }}"
                        data-url="/patologie/{{ $slug }}">
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</x-layout>
