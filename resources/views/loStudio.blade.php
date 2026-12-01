<x-layout
    title="Lo Studio - Studio Podologico AB | Podologo a Legnano"
    description="Scopri lo studio podologico del Dr. Bragagnolo Andrea a Legnano. Ambiente moderno e attrezzato, facilmente accessibile, con sale specializzate per ogni tipo di trattamento."
    ogTitle="Lo Studio - Studio Podologico AB | Podologo a Legnano"
    ogDescription="Visita lo studio podologico del Dr. Bragagnolo Andrea a Legnano. Struttura moderna, accessibile e completamente attrezzata per ogni esigenza podologica."
    ogImage="{{ Vite::asset('resources/images/logoAB.svg') }}"
    page="lo-studio">
    <section class="container min-vh-100 py-5 d-flex align-items-center justify-content-center">
        <div class="row w-100 align-items-stretch justify-content-center g-4 g-lg-5 pt-4">
            <div class="col-12 col-md-6 d-flex">
                <div class="img-studio-container w-100" role="img" aria-label="Galleria fotografica degli ambienti dello Studio Podologico AB a Legnano">
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/ingresso.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/ingresso-1.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-attesa.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-attesa-1.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-attesa-2.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-attesa-3.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-medicazioni-1.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-medicazioni.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-visite-2.webp') }}')"></div>
                    <div class="img-studio" aria-hidden="true" style="background-image: url('{{ Vite::asset('resources/images/sala-visite-3.webp') }}')"></div>
                </div>
            </div>
            <div class="col-12 col-md-6 d-flex">
                <div class="contatti-card w-100 d-flex flex-column justify-content-center align-items-center text-center text-studio">
                    <h1 class="display-5 title1 mb-3">Lo Studio</h1>
                    <p class="fs-6 fw-light mb-3">
                        Lo studio si trova al piano rialzato di un palazzo storico
                        recentemente ristrutturato del centro di Legnano,
                        facilmente raggiungibile sia in macchina che con i mezzi di
                        trasporto.
                    </p>
                    <p class="fs-6 fw-light mb-3">
                        L’edificio presenta due ingressi: il principale su Corso
                        Sempione e uno secondario su Via Girolamo Savonarola, quest’ultimo
                        attrezzato per l’accesso di disabili.
                    </p>
                    <p class="fs-6 fw-light mb-4">
                        Lo studio si sviluppa su una superficie di 100 mq ed è così
                        composto: sala d’attesa con reception, sala medicazioni
                        con poltrona podologica e attrezzatura di sterilizzazione
                        dello strumentario, sala visite e laboratorio per la
                        realizzazione di ortesi plantari su calco in gesso.
                        Lo spazio è stato concepito in modo tale che ogni locale
                        abbia la sua precisa funzione per garantire sempre un
                        servizio di massima qualità al paziente.
                    </p>
                    <div>
                        <a href="/contatti" class="btn-custom" aria-label="Scopri dove trovarmi">
                            scopri dove trovarmi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
