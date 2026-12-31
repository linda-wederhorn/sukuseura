<?php

use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Users\UserResource;
use App\Models\Page;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    Storage::fake('local');
    $this->withoutVite();
    $this->seed(DemoContentSeeder::class);
});

function userWithRole(string $role): User
{
    return User::factory()->create(['role' => $role]);
}

it('sends visitors to the login and refuses other roles', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
    $this->actingAs(userWithRole('member'))->get('/admin')->assertForbidden();
});

it('opens the admin pages', function () {
    $this->actingAs(userWithRole(User::ADMIN));
    $page = Page::first();

    foreach (['/admin', '/admin/pages', '/admin/pages/create', "/admin/pages/{$page->id}/edit", '/admin/products', '/admin/products/create', '/admin/users', '/admin/site-settings', '/admin/profile'] as $url) {
        $this->get($url)->assertOk();
    }
});

it('lets an editor change a page text that visitors then see', function () {
    $this->actingAs(userWithRole(User::EDITOR));
    $page = Page::where('path', 'tarinat')->first();

    Livewire::test(EditPage::class, ['record' => $page->getKey()])
        ->fillForm(['body' => '<p>Uusi teksti</p>'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($page->refresh()->body)->toContain('Uusi teksti');
    $this->get('/tarinat')->assertSee('Uusi teksti');
});

it('saves the home page without changing its address', function () {
    $this->actingAs(userWithRole(User::EDITOR));
    $home = Page::where('path', '/')->first();

    Livewire::test(EditPage::class, ['record' => $home->getKey()])
        ->fillForm(['title' => 'Koti'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($home->refresh())->path->toBe('/')->title->toBe('Koti');
});

it('refuses an address the application uses itself', function () {
    $this->actingAs(userWithRole(User::EDITOR));

    Livewire::test(CreatePage::class)
        ->fillForm(['title' => 'X', 'path' => 'admin/x'])
        ->call('create')
        ->assertHasFormErrors(['path']);
});

it('keeps users and settings for admins only', function () {
    $this->actingAs(userWithRole(User::EDITOR));

    $this->get(UserResource::getUrl())->assertForbidden();
    $this->get(SiteSettings::getUrl())->assertForbidden();
});

it('lets an admin rename the site', function () {
    $this->actingAs(userWithRole(User::ADMIN));

    Livewire::test(SiteSettings::class)
        ->fillForm(['site_name' => 'Uusi nimi'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect(Setting::current())->site_name->toBe('Uusi nimi')->crest->toBe('site/demo-crest.svg');
});
