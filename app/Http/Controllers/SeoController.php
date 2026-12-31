<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $body = config('site.indexable')
            ? "User-agent: *\nDisallow:\nSitemap: ".url('sitemap.xml')."\n"
            : "User-agent: *\nDisallow: /\n";

        return response($body, headers: ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $urls = Page::published()->orderBy('path')->get()
            ->map(fn (Page $page) => '<url><loc>'.e($page->url()).'</loc><lastmod>'.$page->updated_at->toDateString().'</lastmod></url>')
            ->implode('');

        return response(
            '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.$urls.'</urlset>',
            headers: ['Content-Type' => 'application/xml; charset=UTF-8'],
        );
    }
}
