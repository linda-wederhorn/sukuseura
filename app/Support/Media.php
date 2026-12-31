<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

/** Uploaded public images. They live outside the web root and are served through PHP. */
class Media
{
    public const DIRECTORIES = ['site', 'products'];

    public static function url(?string $path): ?string
    {
        if (! $path || ! Storage::disk('local')->exists($path)) {
            return null;
        }

        return '/media/'.$path.'?v='.Storage::disk('local')->lastModified($path);
    }
}
