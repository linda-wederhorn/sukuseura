<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use Throwable;

class ProbeCron extends Command
{
    protected $signature = 'probe:cron';

    protected $description = 'Run migrations from cron and record the result';

    public function handle(): int
    {
        $result = ['time' => now()->toIso8601String(), 'php' => PHP_VERSION];

        try {
            Artisan::call('migrate', ['--force' => true]);
            $result['migrate'] = trim(Artisan::output());
            $result['ok'] = true;
        } catch (Throwable $e) {
            $result['migrate'] = $e->getMessage();
            $result['ok'] = false;
        }

        File::put(storage_path('app/probe-cron.json'), json_encode($result, JSON_PRETTY_PRINT));

        return $result['ok'] ? self::SUCCESS : self::FAILURE;
    }
}
