<x-layout
    title="Studio Podologico AB - Dr. Bragagnolo Andrea | Podologo a Legnano"
    description="Studio podologico specializzato nel trattamento di patologie del piede. Servizi professionali di podologia a Legnano con il Dr. Bragagnolo Andrea."
    ogTitle="Studio Podologico AB - Podologo a Legnano"
    ogDescription="Scopri i servizi professionali di podologia offerti dal Dr. Bragagnolo Andrea nel suo studio a Legnano. Prenota una visita oggi!"
    ogImage="{{ Vite::asset('resources/images/logoAB.svg') }}"
    page="home">
    <div id="home-foot-3d" class="home-foot-3d" aria-hidden="true"></div>
    <section class="min-vh-100 vw-100 row align-items-center justify-content-center overflow-hidden section1 position-relative py-5 py-md-0">
        <div class="col-12 col-md-6 align-self-end align-self-md-center d-flex flex-column mt-4 mt-md-0">
            <img src="{{ Vite::asset('resources/images/logoAB.svg') }}" alt="logo studio podologico AB" class="img-fluid logo mt-3 mt-md-5" width="1048" height="628" fetchpriority="high" decoding="async">
            <div class="logo-text d-flex flex-column align-items-center">
                <h1 class="text-grey text-center mt-2 display-6">ANDREA BRAGAGNOLO </br>Podologo</h1>
                <a class="btn-custom mt-2" href="/contatti" aria-label="Prenota un appuntamento con il Dr. Bragagnolo">prenota un appuntamento</a>
            </div>
        </div>
        <div class="col-12 col-md-6 align-self-end d-flex justify-content-center img-container">
            <img
                src="{{ Vite::asset('resources/images/medico1.webp') }}"
                srcset="{{ Vite::asset('resources/images/medico1-sm.webp') }} 480w, {{ Vite::asset('resources/images/medico1.webp') }} 941w"
                sizes="(max-width: 767px) 260px, 45vw"
                width="941"
                height="1400"
                alt="Dottor Bragagnolo, podologo"
                class="doc-image img-fluid"
                fetchpriority="high"
                decoding="async">
        </div>
        <div class="position-absolute bottom-0 start-50 translate-middle-x pb-4 d-none d-md-flex justify-content-center mouse-container" aria-hidden="true">
            <div class="mouse"></div>
        </div>
    </section>
    <section class="min-vh-100 vw-100 row align-items-center justify-content-center section2 py-5">
        <div class="col-11 col-md-7 col-lg-6 text-center d-flex flex-column align-items-center justify-content-center section-card">
            <h2 class="fw-semibold text-grey title1">Prevenzione</h2>
            <p class="parag-1 text-grey mb-3">
                Insieme delle azioni ed attività che mirano a ridurre mortalità, morbilità o effetti dovuti a determinati
                fattori di rischio o patologie.
            </p>
            <p class="parag-2 text-grey">
                Facciamo in modo che Prevenzione non sia solo una definizione ma un gesto concreto.
            </p>
            <div class="py-2 px-4 mt-4 cit text-center text-grey">
                <blockquote>
                    <em>Gli intellettuali risolvono i problemi, i geni li prevengono</em>
                </blockquote>
                <cite>Albert Einstein</cite><br />
                <img class="img-fluid sign" src="{{ Vite::asset('resources/images/Albert_Einstein_signature_1934.svg') }}"
                    alt="Firma di Albert Einstein" width="468" height="70" loading="lazy" decoding="async">
            </div>
        </div>
    </section>
    <section class="container-fluid section d-flex section3 py-5">
        <div class="bg-sky"></div>
        <div class="row min-vh-100 vw-100 justify-content-center align-items-center text-1">
            <div class="col-11 col-md-7 col-lg-6 section-card">
                <h2 class="fw-semibold text-grey title3">
                    Filosofia
                </h2>
                <p class="splt2 fs-6 text-grey parag-3">
                    Oggi è ancora diffusa la mentalità che se il nostro corpo
                    inizia a mutare ma non fa male allora non serve fare nulla,
                    il fatto però è che quando al contrario iniziano i sintomi
                    spesso è troppo tardi.
                    Non di rado mi trovo a seguire il percorso post-operatorio di
                    pazienti sottoposti ad interventi chirurgici al piede che
                    pensano di risolvere definitivamente i loro problemi, ignari
                    del fatto che il chirurgo può correggere la deformità ma non
                    la causa.
                    Questo modo di pensare non è più accettabile e deve
                    essere sostituito da una filosofia improntata alla
                    prevenzione di un problema.
                </p>
            </div>
        </div>
    </section>
    <section class="container-fluid section d-flex section4 py-5">
        <div class="row min-vh-100 vw-100 align-items-center justify-content-center text-1">
            <div class="col-11 col-md-7 col-lg-6 section-card">
                <h2 class="fw-semibold text-grey title4">
                    Missione
                </h2>
                <p class="splt2 fs-6 text-grey parag-4">
                    Il podologo deve avere le stesse conoscenze di anatomia,
                    biomeccanica e fisiologia di un medico chirurgo ma con un
                    intento diverso cioè fornire al paziente tutte le indicazioni e
                    i mezzi per poter evitare che un domani quello stesso
                    paziente si debba sottoporre ad un intervento chirurgico,
                    terapia invasiva per eccellenza e non reversibile, quindi
                    come tale non priva di rischi e possibili effetti collaterali e
                    da ritenersi sempre l’ultima delle alternative.
                </p>
            </div>
        </div>
    </section>
    <section class="container-fluid section d-flex section5 py-5">
        <div class="row min-vh-100 vw-100 align-items-center justify-content-center text-1">
            <div class="col-11 col-md-7 col-lg-6 section-card">
                <h2 class="fw-semibold text-grey title5">
                    Visione
                </h2>
                <p class="splt2 fs-6 text-grey parag-5">
                    Non è possibile concepire il piede come una struttura a sé
                    stante poiché questo in realtà è solo parte di un sistema
                    ben più complesso quale è l’arto inferiore.
                    È necessario cercare di rendere comprensibili al paziente,
                    anche mediante esempi di uso comune, le dinamiche che
                    regolano tale sistema in quanto disfunzioni del piede hanno
                    conseguenze anche su strutture sovrapodaliche.
                    I pazienti infatti ignorano che lombalgie o gonalgie croniche
                    possano derivare dal piede e da un suo malfunzionamento,
                    causa altresì della metamorfosi della struttura podalica,
                    ritenuta erroneamente ereditaria.
                    Investire sulla prevenzione del piede significa quindi
                    investire non solo sulla prevenzione di quest’ultimo ma
                    anche sulla prevenzione di molte patologie a carico
                    dell’apparato locomotore dell’arto inferiore.
                </p>
            </div>
        </div>
    </section>
    <section class="container-fluid section d-flex section6 py-5">
        <div class="row min-vh-100 vw-100 align-items-center justify-content-center text-1">
            <div class="col-11 col-md-7 col-lg-6 section-card">
                <h2 class="fw-semibold text-grey title6">
                    Prospettiva
                </h2>
                <p class="splt2 fs-6 text-grey parag-6">
                    Sradicare la mentalità attendista delle persone e fare luce
                    sulle dinamiche del piede, al fine di far comprendere che
                    ereditario non è la deformità ma il malfunzionamento del
                    sistema e come tale può portare delle problematiche.
                    Diffondere una mentalità preventiva per ridurre il numero
                    di pazienti che ogni giorno si sottopone ad un intervento
                    chirurgico al piede, pensando di risolvere definitivamente
                    tutti i propri mali.
                    Educare il paziente a dare ascolto al proprio corpo e non
                    trascurare i segnali che quest’ultimo fornisce come
                    avvertimento di qualcosa che non funziona.
                    Prevenire una patologia significa garantirsi una migliore
                    qualità di vita per più tempo.
                </p>
            </div>
        </div>
    </section>
    <div class="container fixed-bottom btn-footer">
        <div class="row justify-content-center">
            <div class="col-12 d-flex justify-content-center p-5">
                <a class="btn-custom" href="/contatti">prenota un appuntamento</a>
            </div>
        </div>
    </div>
</x-layout>
