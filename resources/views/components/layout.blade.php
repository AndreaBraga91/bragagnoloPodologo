<!doctype html>
<html lang="it">

<head>
    <meta charset="UTF-8" />
    <link rel="icon" href="{{ Vite::asset('resources/images/logoAB.svg') }}" />
    <link rel="apple-touch-icon" href="{{ Vite::asset('resources/images/logoAB.svg') }}" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    @if (app()->environment('production'))
        <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    @endif
    <meta name="robots" content="{{ $robots ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
    <title>{{ $title ?? 'Studio Podologico AB - Dr. Bragagnolo Andrea | Podologo a Legnano' }}</title>
    <meta name="description" content="{{ $description ?? 'Studio podologico specializzato nel trattamento di patologie del piede, unghia incarnita, alluce valgo e plantari su misura a Legnano con il Dr. Bragagnolo Andrea.' }}">
    <meta name="author" content="Dr. Bragagnolo Andrea">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="{{ $ogType ?? 'website' }}">
    <meta property="og:locale" content="it_IT">
    <meta property="og:site_name" content="Studio Podologico AB - Dr. Bragagnolo Andrea">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $ogTitle ?? $title ?? 'Studio Podologico AB - Dr. Bragagnolo Andrea' }}">
    <meta property="og:description" content="{{ $ogDescription ?? $description ?? 'Studio podologico specializzato nel trattamento di patologie del piede a Legnano.' }}">
    <meta property="og:image" content="{{ $ogImage ?? Vite::asset('resources/images/logoAB.svg') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $ogTitle ?? $title ?? 'Studio Podologico AB - Dr. Bragagnolo Andrea' }}">
    <meta name="twitter:description" content="{{ $ogDescription ?? $description ?? 'Studio podologico specializzato nel trattamento di patologie del piede a Legnano.' }}">
    <meta name="twitter:image" content="{{ $ogImage ?? Vite::asset('resources/images/logoAB.svg') }}">

    <!-- Canonical URL -->
    <link rel="canonical" href="{{ url()->current() }}" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Josefin+Sans:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">
    <script id="Cookiebot" src="https://consent.cookiebot.com/uc.js" data-cbid="aac44f96-0881-4372-b0db-0295c737f75d" data-blockingmode="auto" type="text/javascript"></script>
    @vite(['resources/js/app.js'])

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "MedicalBusiness",
        "name": "Studio Podologico AB - Dr. Bragagnolo Andrea",
        "description": "Studio podologico specializzato nella prevenzione e nel trattamento conservativo delle patologie del piede e realizzazione di ortesi plantari su misura a Legnano.",
        "image": "{{ Vite::asset('resources/images/logoAB.svg') }}",
        "@id": "{{ url('/') }}",
        "url": "{{ url('/') }}",
        "telephone": "+39 340 8490061",
        "email": "dottbragagnolo@gmail.com",
        "vatID": "03462770128",
        "medicalSpecialty": "Podiatry",
        "founder": {
            "@type": "Person",
            "name": "Dr. Andrea Bragagnolo",
            "jobTitle": "Podologo",
            "sameAs": [
                "https://www.miodottore.it/profilo/andrea-bragagnolo",
                "https://share.google/EMqeG6Zd1iSmDb7Cc"
            ]
        },
        "sameAs": [
            "https://share.google/EMqeG6Zd1iSmDb7Cc",
            "https://www.miodottore.it/profilo/andrea-bragagnolo"
        ],
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Corso Sempione, 119",
            "addressLocality": "Legnano",
            "addressRegion": "MI",
            "postalCode": "20025",
            "addressCountry": "IT"
        },
        "areaServed": ["Legnano", "Busto Arsizio", "Milano", "Alto Milanese"],
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": 45.59620827107636,
            "longitude": 8.921025676112418
        },
        "openingHoursSpecification": [
            {
                "@type": "OpeningHoursSpecification",
                "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
                "opens": "08:00",
                "closes": "19:00"
            }
        ],
        "priceRange": "€€"
    }
    </script>
    {{ $schema ?? '' }}
</head>

<body style="overflow-x: clip;">
    <a href="#main-content" class="skip-link">Salta al contenuto principale</a>
    <div class="loader" aria-hidden="true"
        style="height: 100vh; width: 100vw; background-color: rgb(193, 186, 176); position: fixed; top:0; left:0;">
    </div>
    <button type="button" id="nav-icon" aria-label="Apri il menu di navigazione" aria-expanded="false" aria-controls="main-navigation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </button>
    <a href="/" class="nav-logo fixed-top" aria-label="Torna alla home page">
        <img src="{{ Vite::asset('resources/images/logoAB.svg') }}" alt="Studio Podologico AB - Dr. Bragagnolo Andrea Logo" class="img-fluid">
    </a>
    <nav id="main-navigation" class="container-fluid bg-beige" aria-label="Menu principale" aria-hidden="true" inert>
        <div class="text-grey container-fluid">
            <div class="row vh-100 align-items-center">
                <div class="col-12">
                    <div class="text-center display-2"><a class="navbar-link" href="/" aria-label="Vai alla home page">HOME</a></div>
                    <div class="text-center display-2"><a class="navbar-link" href="/patologie" aria-label="Esplora le patologie trattate">PATOLOGIE</a></div>
                    <div class="text-center display-2"><a class="navbar-link" href="/chi-sono" aria-label="Scopri chi è il Dr. Bragagnolo">CHI SONO</a></div>
                    <div class="text-center display-2"><a class="navbar-link" href="/lo-studio" aria-label="Visita lo studio podologico">LO STUDIO</a></div>
                    @if (\App\Models\SiteSetting::blogEnabled())
                        <div class="text-center display-2"><a class="navbar-link" href="/blog" aria-label="Leggi il blog dello studio">BLOG</a></div>
                    @endif
                    <div class="text-center display-2"><a class="navbar-link" href="/contatti" aria-label="Contatta lo studio">CONTATTI</a></div>
                </div>
            </div>
        </div>
    </nav>
    <main id="main-content" tabindex="-1" class="bg-beige container-fluid" style="overflow-x: clip;" data-page="{{ $page }}">
        {{ $slot }}
    </main>
    <footer class="container-fluid bg-beige pt-3">
        <div class="row justify-content-center">
            <a href="/" class="col-12 d-flex justify-content-center">
                <img src="{{ Vite::asset('resources/images/logoAB.svg') }}" alt="Logo Studio Podologico AB" class="footer-logo" width="40" height="40" loading="lazy" decoding="async">
            </a>
            <div class="col-12 col-md-2 d-flex justify-content-center">
                <div class="py-2"><a class="navbar-link" href="/">HOME</a></div>
            </div>
            <div class="col-12 col-md-2 d-flex justify-content-center">
                <div class="py-2"><a class="navbar-link" href="/patologie">PATOLOGIE</a></div>
            </div>
            <div class="col-12 col-md-2 d-flex justify-content-center">
                <div class="py-2"><a class="navbar-link" href="/chi-sono">CHI SONO</a></div>
            </div>
            <div class="col-12 col-md-2 d-flex justify-content-center">
                <div class="py-2"><a class="navbar-link" href="/lo-studio">LO STUDIO</a></div>
            </div>
            @if (\App\Models\SiteSetting::blogEnabled())
                <div class="col-12 col-md-2 d-flex justify-content-center">
                    <div class="py-2"><a class="navbar-link" href="/blog">BLOG</a></div>
                </div>
            @endif
            <div class="col-12 col-md-2 d-flex justify-content-center">
                <div class="py-2"><a class="navbar-link" href="/contatti">CONTATTI</a></div>
            </div>
            <div class="col-8 col-md-4 my-5  p-4 text-center personal-data">
                <p>Andrea Bragagnolo PIVA: 03462770128</p>
                <p>Corso Sempione, 119</p>
                <p>20025 Legnano (MI)</p>
                <a class="link fw-semibold mx-2" href="tel:+393408490061">+39 340 8490061</a>
                <span>|</span>
                <a class="link fw-semibold mx-2" href="mailto:dottbragagnolo@gmail.com">dottbragagnolo@gmail.com</a>
                <a class="mt-2" href="https://wa.me/393408490061" aria-label="Contatta lo Studio Podologico AB su WhatsApp">
                    <img src="{{ Vite::asset('resources/images/WhatsAppButtonWhiteSmall.svg') }}" alt="Contatta lo studio su WhatsApp"
                        class="whatsapp" loading="lazy" decoding="async">
                </a>
                <div>
                    <button type="button" class="btn-foot" data-bs-toggle="modal"
                        data-bs-target="#informazioniLegali">Informazioni Legali</button> <span>|</span> <button
                        type="button" class="btn-foot" data-bs-toggle="modal"
                        data-bs-target="#privacyAndCookies">Privacy Policy e Cookie Policy</button>
                </div>
            </div>
        </div>
    </footer>

    <!-- Modals -->
    <div class="modal fade" id="informazioniLegali" tabindex="-1" aria-labelledby="informazioni-legali-label"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="informazioni-legali-label">Informazioni Legali</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    I testi, le informazioni e gli altri dati pubblicati in questo sito nonchè i link ad altri siti
                    presenti sul web hanno esclusivamente scopo informativo e non assumono alcun carattere di
                    ufficialità. Non assume alcuna responsabilità per eventuali errori od omissioni di qualsiasi tipo e
                    per qualunque tipo di danno diretto, indiretto o accidentale derivante dalla lettura o dall'impiego
                    delle informazioni pubblicate, o di qualsiasi forma di contenuto presente nel sito o per l'accesso o
                    l'uso del materiale contenuto in altri siti.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="privacyAndCookies" tabindex="-1" aria-labelledby="privacy-cookies-label"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="privacy-cookies-label">Privacy Policy e Cookie Policy</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h2>Informativa privacy ai sensi degli artt. 13-14 del Regolamento Europeo “Privacy” (GDPR)</h2>
                    <p>
                        I dati personali da Lei inseriti, sono trattati dal proprietario del sito Dr. Bragagnolo Andrea
                        Podologo - Corso Sempione 119 - 20025 Legnano (MI) - +39 340 8490061 in qualità di Titolare, per
                        finalità connesse alla fornitura dei servizi da Lei richiesti (a titolo esemplificativo:
                        richiedere informazioni, registrarsi al sito per ricevere vantaggi e offerte, ottenere
                        preventivi, effettuare pagamenti, acquistare beni e riceverli presso un domicilio da Lei
                        indicato, effettuare una prenotazione, scambiare documenti). Inoltre, i dati da Lei forniti,
                        potrebbero essere trattati, solo su Suo esplicito consenso, al fine di inviarLe comunicazioni di
                        natura commerciale via email o sms relativamente ai servizi offerti dal Titolare. Nel primo
                        caso, la base giuridica del trattamento è l’esecuzione di un accordo; nel secondo caso è il
                        consenso. I trattamenti avverranno con modalità elettroniche e verranno messi a disposizione
                        delle terze parti (Responsabili Esterni del trattamento) nell’ambito dell’Unione Europea o in
                        Paesi extra UE, regolarmente contrattualizzate e che offrono adeguate garanzie di sicurezza,
                        necessarie per la fornitura di servizi essenziali al soddisfacimento delle Sue esigenze. Tali
                        Responsabili Esterni, il cui elenco è disponibile dietro richiesta, possono appartenere a
                        categorie di soggetti che supportano il Titolare nell’erogazione dei servizi offerti tramite il
                        presente sito (quali, a titolo esemplificativo: sviluppatori software e gestori di siti web,
                        spedizionieri). Inoltre, saranno trattati per finalità di analisi statistiche e di marketing
                        diretto, in maniera anonima, come meglio specificato dalla cookie policy. Per modificare o
                        cancellare i soli dati che sono archiviati sui sistemi che erogano il presente sito, cliccare
                        qui. Le informazioni da lei inserite nel form (compreso il suo indirizzo email) potranno essere
                        comunicate a una società terza che agirà in qualità di Responsabile esterno e che supporta il
                        Titolare nella gestione del sito e nell’evasione della sua richiesta. Nel caso di richiesta di
                        cancellazione dei suoi dati, La informiamo che potrebbe non essere più possibile continuare a
                        fornirLe il servizio richiestoci. La informiamo, infine, che potrà proporre reclamo all’Autorità
                        Garante per la Protezione dei Dati, qualora ritenesse siano stati violati i suoi diritti.
                    </p>
                    <h2>Cookie Policy</h2>
                    <script id="CookieDeclaration" src="https://consent.cookiebot.com/aac44f96-0881-4372-b0db-0295c737f75d/cd.js" type="text/javascript" async></script>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
