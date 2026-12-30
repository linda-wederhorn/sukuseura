<?php

use Illuminate\Contracts\Console\Kernel;

// Entry point for the hosting cron manager, which can only call one PHP file.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

exit($app->make(Kernel::class)->call('probe:cron'));
