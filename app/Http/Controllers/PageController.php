<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $path = trim($request->path(), '/') ?: Page::HOME;
        $page = Page::published()->where('path', $path)->firstOrFail();

        $pages = Page::published()->orderBy('sort')->orderBy('title')
            ->get(['path', 'title', 'description', 'menu_label', 'home_card', 'footer_link']);

        $settings = Setting::current();
        $title = $page->isHome() ? $settings->site_name.' '.Str::lower((string) $settings->subtitle) : $page->title.' – '.$settings->site_name;
        $title = trim($title);

        $children = $page->isHome() ? collect() : $pages->filter(fn (Page $p) => str_starts_with($p->path, $page->path.'/'));

        $link = fn (Page $p) => ['href' => $p->href(), 'title' => $p->title, 'description' => $p->description];

        return Inertia::render('Page', [
            'title' => $title,
            'site' => [
                'name' => $settings->site_name,
                'subtitle' => $settings->subtitle,
                'crest' => Media::url($settings->crest),
                'banner' => Media::url($settings->banner),
            ],
            'menu' => $pages->whereNotNull('menu_label')->values()->map(fn (Page $p) => [
                'href' => $p->href(),
                'label' => $p->menu_label,
                // A subpage keeps its section highlighted.
                'current' => $p->path === $page->path || str_starts_with($page->path, $p->path.'/'),
            ]),
            'page' => [
                'title' => $page->title,
                'lang' => $page->lang,
                'home' => $page->isHome(),
                'lead' => $page->lead,
                'body' => $page->safeBody(),
            ],
            'cards' => $page->isHome() ? $pages->where('home_card', true)->values()->map($link) : [],
            'children' => $children->values()->map($link),
            'footerLinks' => ($page->isHome() || $children->isNotEmpty()) ? $pages->where('footer_link', true)->values()->map($link) : [],
            'products' => $page->template === 'products'
                ? Product::query()->where('published', true)->orderBy('sort')->orderBy('name')->get()->map(fn (Product $p) => [
                    'id' => $p->id,
                    'name' => $p->name,
                    'price' => $p->price === null ? null : number_format((float) $p->price, 2, ',', ' ').' €',
                    'image' => Media::url($p->image),
                    'description' => $p->description,
                ])
                : [],
        ])->withViewData('meta', [
            'title' => $title,
            'description' => $page->description,
            'url' => $page->url(),
            'lang' => $page->lang,
            'siteName' => $settings->site_name,
            'image' => Media::url($settings->banner) ? url(Media::url($settings->banner)) : null,
            'home' => $page->isHome(),
        ])->toResponse($request);
    }
}
