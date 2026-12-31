<?php

use App\Models\User;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('local'));

it('creates one admin from the configured address and demo content', function () {
    config(['site.admin_email' => 'admin@example.com']);

    $this->artisan('app:deploy')->assertSuccessful();
    $this->artisan('app:deploy')->assertSuccessful();

    expect(User::where('role', User::ADMIN)->pluck('email')->all())->toBe(['admin@example.com']);
    $this->assertDatabaseCount('settings', 1);
});

it('adds no demo content to the public site', function () {
    config(['site.indexable' => true]);

    $this->artisan('app:deploy')->assertSuccessful();

    $this->assertDatabaseCount('pages', 0);
});
