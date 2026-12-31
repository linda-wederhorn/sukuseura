<?php

use Illuminate\Contracts\Console\Kernel;

// Entry point for the hosting cron manager, which can only call one PHP file.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

// A deploy arrives as one archive; unpack it before loading anything from it.
$release = __DIR__.'/release.zip';

if (is_file($release)) {
    $zip = new ZipArchive;

    if ($zip->open($release) !== true || ! $zip->extractTo(__DIR__)) {
        fwrite(STDERR, "Could not unpack release.zip\n");
        exit(1);
    }

    $zip->close();
    unlink($release);
}

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';

exit($app->make(Kernel::class)->call('probe:cron'));
