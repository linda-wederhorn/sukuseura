<?php

namespace App\Http\Controllers;

use App\Support\Media;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class MediaController extends Controller
{
    public function __invoke(string $directory, string $file): Response
    {
        $path = $directory.'/'.$file;

        abort_unless(in_array($directory, Media::DIRECTORIES, true) && Storage::disk('local')->exists($path), 404);

        // The sandbox stops scripts in an uploaded SVG from running if it is opened directly.
        return Storage::disk('local')->response($path, headers: [
            'Cache-Control' => 'public, max-age=31536000, immutable',
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; sandbox",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
