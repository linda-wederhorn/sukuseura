<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class Deploy extends Command
{
    protected $signature = 'app:deploy';

    protected $description = 'Finish a deploy from cron: migrate, publish assets, first admin and demo content';

    public function handle(): int
    {
        $this->call('migrate', ['--force' => true]);
        $this->publishWebFiles();
        $this->ensureAdmin();

        if (! config('site.indexable')) {
            $this->call('db:seed', ['--class' => DemoContentSeeder::class, '--force' => true]);
        }

        return self::SUCCESS;
    }

    /**
     * The web root is a separate folder that holds only the front controller, so CSS and
     * JavaScript are copied there. The deploy archive brings deploy.json to say where it is.
     */
    private function publishWebFiles(): void
    {
        $marker = base_path('deploy.json');

        if (! File::exists($marker)) {
            return;
        }

        ['app' => $app, 'web' => $web] = json_decode(File::get($marker), true);

        $root = Str::beforeLast(base_path().'/', $app);
        $target = $root.$web;

        if (! File::isDirectory($target)) {
            $this->fail("Web folder not found: {$target}");
        }

        foreach (['build', 'css', 'js', 'fonts'] as $directory) {
            if (File::isDirectory(public_path($directory))) {
                File::copyDirectory(public_path($directory), $target.$directory);
            }
        }

        // A static robots.txt from an earlier release would hide the one the app serves.
        File::delete($target.'robots.txt');
        File::delete($marker);
    }

    private function ensureAdmin(): void
    {
        $email = config('site.admin_email');

        if (! $email || User::query()->where('role', User::ADMIN)->exists()) {
            return;
        }

        User::query()->updateOrCreate(['email' => $email], [
            'name' => 'Ylläpitäjä',
            'password' => Str::password(40),
            'role' => User::ADMIN,
        ]);
    }
}
