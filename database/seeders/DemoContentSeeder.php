<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Made-up content, so that the site can be tried before the real texts are added. */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        if (Page::query()->exists()) {
            return;
        }

        Storage::disk('local')->put('site/demo-crest.svg', file_get_contents(database_path('demo/crest.svg')));
        Storage::disk('local')->put('site/demo-banner.jpg', file_get_contents(database_path('demo/banner.jpg')));

        Setting::query()->firstOrCreate([], [
            'site_name' => 'Koivuranta',
            'subtitle' => 'Sukuseura',
            'crest' => 'site/demo-crest.svg',
            'banner' => 'site/demo-banner.jpg',
        ]);

        $pages = [
            ['/', 'Etusivu', 'Suvun tunnettu alkukoti on keksityssä Mäntyniemen kylässä.', '<h2>Sukuseura</h2><p>Koivurannan sukuseura on keksitty esimerkki. Siihen kuuluu parikymmentä perhettä.</p><p><a href="/sukuseura">Lue lisää seurasta</a></p>', []],
            ['sukututkimus', 'Sukututkimus', 'Suvun juuret ulottuvat 1700-luvulle.', '<h2>Juuret</h2><p>Nimi Koivuranta alkoi esiintyä kirkonkirjoissa 1700-luvulla. Tämä on esimerkkitekstiä.</p><h2>Sukuhaarat</h2><ul><li>Yläkylän haara</li><li>Rantatalon haara</li></ul>', ['menu_label' => 'Sukututkimus', 'home_card' => true, 'description' => 'Juuret, sukuhaarat ja sukupuu.']],
            ['sukuseura', 'Sukuseura', 'Seura yhdistää suvun jäseniä.', '<p>Jäseneksi voi tulla jokainen suvusta polveutuva puolisoineen.</p><h2>Säännöt</h2><p>Esimerkki säännöistä.</p>', ['menu_label' => 'Sukuseura']],
            ['sukuseura/neuvosto', 'Sukuneuvosto', null, '<p>Puheenjohtaja: Aino Esimerkki. Sihteeri: Eero Malli.</p>', ['description' => 'Seuran toimijat.']],
            ['sukuseura/tuotteet', 'Sukutuotteet', 'Tilaukset sihteeriltä.', null, ['template' => 'products', 'description' => 'Viirit ja muut tuotteet.']],
            ['tarinat', 'Tarinat', 'Kirjoituksia suvun vaiheista.', '<h2>Myllärin talvi</h2><p>Keksitty tarina talvesta, jolloin mylly pysähtyi.</p>', ['menu_label' => 'Tarinat', 'home_card' => true, 'description' => 'Kirjoituksia suvun vaiheista.']],
            ['valokuvat', 'Valokuvat', null, '<p>Kuva-albumit lisätään myöhemmin.</p>', ['menu_label' => 'Valokuvat', 'home_card' => true, 'description' => 'Kuvia ja karttoja.']],
            ['linkit', 'Linkit', null, '<ul><li><a href="https://example.com">Esimerkkilinkki</a></li></ul>', ['menu_label' => 'Linkit']],
            ['en', 'In English', 'This is a made-up family society.', '<h2>Roots</h2><p>The name Koivuranta appears in the 1700s.</p>', ['menu_label' => 'In English', 'lang' => 'en']],
            ['yhteys', 'Yhteys', null, '<p>Sihteeri: sihteeri@example.com</p>', ['footer_link' => true]],
            ['tietosuoja', 'Tietosuoja', null, '<p>Tietosuojaseloste lisätään ennen jäsenosaston avaamista.</p>', ['footer_link' => true]],
        ];

        foreach ($pages as $sort => [$path, $title, $lead, $body, $extra]) {
            Page::query()->create(['path' => $path, 'title' => $title, 'lead' => $lead, 'body' => $body, 'sort' => ($sort + 1) * 10, ...$extra]);
        }

        Product::query()->create(['name' => 'Pöytäviiri', 'price' => 35, 'description' => 'Vaakunalla varustettu viiri.', 'sort' => 10]);
        Product::query()->create(['name' => 'Sukukirja', 'price' => 20, 'description' => 'Esimerkkituote.', 'sort' => 20]);
    }
}
