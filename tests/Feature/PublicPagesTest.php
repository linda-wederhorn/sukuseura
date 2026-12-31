<?php

use App\Models\Page;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia;

beforeEach(function () {
    Storage::fake('local');
    $this->withoutVite();
    $this->seed(DemoContentSeeder::class);
});

it('shows every demo page', function () {
    foreach (Page::all() as $page) {
        $this->get($page->href())->assertOk();
    }
});

it('puts title, description and canonical address in the served HTML', function () {
    $this->get('/sukututkimus')
        ->assertSee('<title data-inertia>Sukututkimus – Koivuranta</title>', false)
        ->assertSee('<meta name="description" content="Juuret, sukuhaarat ja sukupuu.">', false)
        ->assertSee('<link rel="canonical" href="'.url('sukututkimus').'">', false);
});

it('marks the section of a subpage as current', function () {
    $this->get('/sukuseura/neuvosto')->assertInertia(fn (AssertableInertia $page) => $page
        ->where('menu.1.label', 'Sukuseura')
        ->where('menu.1.current', true));
});

it('hides unpublished and unknown pages', function () {
    Page::where('path', 'tarinat')->update(['published' => false]);

    $this->get('/tarinat')->assertNotFound();
    $this->get('/ei-ole')->assertNotFound();
});

it('removes scripts from page text', function () {
    Page::where('path', 'tarinat')->update(['body' => '<p onclick="x()">Hei</p><script>alert(1)</script>']);

    $this->get('/tarinat')->assertInertia(fn (AssertableInertia $page) => $page->where('page.body', '<p>Hei</p>'));
});

it('keeps a test site out of search engines and lets production in', function () {
    $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    $this->get('/robots.txt')->assertSee('Disallow: /');

    config(['site.indexable' => true]);

    $this->get('/')->assertHeaderMissing('X-Robots-Tag');
    $this->get('/robots.txt')->assertSee('Sitemap:');
    $this->get('/sitemap.xml')->assertOk()->assertSee(url('sukututkimus'));
});

it('serves uploaded site images and nothing else', function () {
    Storage::disk('local')->put('secret/members.pdf', 'x');

    $this->get('/media/site/demo-crest.svg')->assertOk()->assertHeader('Content-Security-Policy');
    $this->get('/media/secret/members.pdf')->assertNotFound();
    $this->get('/media/site/missing.png')->assertNotFound();
});
