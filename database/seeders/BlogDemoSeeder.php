<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('is_admin', true)->first();
        if (!$admin) {
            return;
        }

        SiteSetting::setBool('blog_enabled', true);

        Post::updateOrCreate(
            ['slug' => 'prevenire-unghia-incarnita-5-abitudini'],
            [
                'user_id' => $admin->id,
                'title' => 'Prevenire l’unghia incarnita: 5 abitudini quotidiane per la salute dell’alluce',
                'listing_excerpt' => 'Taglio corretto, scelta della calzatura e igiene: i gesti concreti per evitare infiammazioni dolorose e recidive dell’onicocriptosi.',
                'listing_image' => 'blog/listings/unghia-incarnita.webp',
                'detail_image' => 'blog/details/unghia-incarnita-detail.webp',
                'content' => '<p class="ql-font-josefin">L’<strong>onicocriptosi</strong>, comunemente conosciuta come unghia incarnita, è uno dei motivi più frequenti di visita podologica. Nella maggior parte dei casi nasce da piccoli errori ripetuti nel tempo che portano il margine della lamina a confliggere con i tessuti molli.</p><h2 class="ql-font-josefin">1. Tagliare l’unghia in modo lineare</h2><p class="ql-font-josefin">Evita di arrotondare eccessivamente gli angoli o tagliare la lamina troppo corta: il taglio deve seguire un andamento dritto, lasciando gli spigoli liberi di crescere oltre il solco ungueale.</p><h2 class="ql-font-josefin">2. Scegliere calzature con punta adeguata</h2><p class="ql-font-josefin">Scarpe troppo strette o rigide comprimono l’alluce contro le altre dita, aumentando la pressione laterale. Preferisci tomaie morbide e un avampiede ampio.</p><h2 class="ql-font-josefin">3. Non intervenire con rimedi fai-da-te</h2><p class="ql-font-josefin">Quando compare arrossamento o dolore, tentare di rimuovere lo spigolo da soli può peggiorare l’infiammazione e favorire la formazione di un granuloma. Una valutazione podologica tempestiva permette un trattamento conservativo rapido e indolore.</p><blockquote><p class="ql-font-josefin">La prevenzione è il primo passo per evitare che un piccolo fastidio si trasformi in un problema cronico.</p></blockquote>',
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ]
        );

        Post::updateOrCreate(
            ['slug' => 'plantari-su-misura-calco-gessato-quando-servono'],
            [
                'user_id' => $admin->id,
                'title' => 'Plantari su misura su calco gessato: quando servono davvero',
                'listing_excerpt' => 'Come funziona la valutazione biomeccanica e perché un’ortesi plantare funzionale può prevenire sovraccarichi su piede, ginocchio e schiena.',
                'listing_image' => 'blog/listings/plantari-su-misura.webp',
                'detail_image' => 'blog/details/plantari-su-misura-detail.webp',
                'content' => '<p class="ql-font-josefin">Il piede non lavora mai in modo isolato: è la base di appoggio dell’intero arto inferiore. Alterazioni dell’appoggio come il <strong>piede piatto</strong>, il <strong>piede cavo</strong> o un eccesso di pronazione possono generare nel tempo dolori non solo locali, ma anche a livello di ginocchio e zona lombare.</p><h2 class="ql-font-josefin">Perché il calco in gesso fa la differenza</h2><p class="ql-font-josefin">La realizzazione dell’ortesi plantare su <strong>calco gessato</strong> consente di rilevare fedelmente la morfologia del piede in posizione corretta, permettendo al podologo di progettare un sostegno su misura calibrato sulle reali esigenze biomeccaniche del paziente.</p><h2 class="ql-font-josefin">Quando richiedere una valutazione</h2><ul><li class="ql-font-josefin">Dolore al tallone al risveglio o dopo lunghe camminate (possibile fascite plantare)</li><li class="ql-font-josefin">Bruciore o callosità ricorrenti sotto l’avampiede (metatarsalgia)</li><li class="ql-font-josefin">Affaticamento precoce durante l’attività sportiva o lavorativa</li></ul><p class="ql-font-josefin">Investire nella prevenzione biomeccanica significa proteggere l’equilibrio dell’intero apparato locomotore.</p>',
                'status' => 'published',
                'published_at' => now()->subDay(),
            ]
        );
    }
}
