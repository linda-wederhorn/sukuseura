<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ProbeController extends Controller
{
    /** Stage 0 checks. Add ?image=24 (megapixels) or ?mail=1 to run the slower ones. */
    public function __invoke(Request $request, string $token): JsonResponse
    {
        abort_unless(config('probe.token') && hash_equals(config('probe.token'), $token), 404);

        $cronFile = storage_path('app/probe-cron.json');

        $report = [
            'php' => PHP_VERSION,
            'memory_limit' => ini_get('memory_limit'),
            'base_path' => base_path(),
            'database' => $this->attempt(fn () => [
                'driver' => DB::getDriverName(),
                'version' => DB::getPdo()->getAttribute(\PDO::ATTR_SERVER_VERSION),
                'migrations' => DB::table('migrations')->count(),
            ]),
            'cron' => File::exists($cronFile) ? json_decode(File::get($cronFile), true) : 'not run yet',
        ];

        if ($request->filled('image')) {
            $report['image'] = $this->attempt(fn () => $this->resize(min(60, max(1, $request->integer('image')))));
        }

        if ($request->boolean('mail')) {
            $report['mail'] = $this->attempt(function () {
                Mail::raw(config('app.name').' testiviesti '.now(), fn ($m) => $m
                    ->to(config('probe.mail_to'))
                    ->subject('Testiviesti: '.config('app.name')));

                return 'sent';
            });
        }

        return response()->json($report, options: JSON_PRETTY_PRINT)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function attempt(callable $check): mixed
    {
        try {
            return $check();
        } catch (Throwable $e) {
            return ['error' => $e->getMessage()];
        }
    }

    /** Make a camera-sized JPEG, then shrink it to 2000 px wide. An out-of-memory error shows as HTTP 500. */
    private function resize(int $megapixels): array
    {
        $width = (int) sqrt($megapixels * 1_000_000 * 1.5);
        $height = intdiv($width * 2, 3);
        $path = tempnam(sys_get_temp_dir(), 'probe');

        $source = imagecreatetruecolor($width, $height);
        imagejpeg($source, $path);
        unset($source);

        memory_reset_peak_usage();
        $start = microtime(true);
        $photo = imagecreatefromjpeg($path);
        $small = imagescale($photo, 2000);
        imagejpeg($small, $path);
        unlink($path);

        return [
            'source' => "{$width}x{$height}",
            'seconds' => round(microtime(true) - $start, 2),
            'peak_mb' => round(memory_get_peak_usage(true) / 1048576),
        ];
    }
}
