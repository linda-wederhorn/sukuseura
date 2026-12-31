<!DOCTYPE html>
<html lang="{{ $meta['lang'] ?? 'fi' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title data-inertia>{{ $meta['title'] ?? config('app.name') }}</title>
    @isset($meta)
        @if ($meta['description'])
            <meta name="description" content="{{ $meta['description'] }}">
            <meta property="og:description" content="{{ $meta['description'] }}">
        @endif
        <link rel="canonical" href="{{ $meta['url'] }}">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $meta['title'] }}">
        <meta property="og:url" content="{{ $meta['url'] }}">
        <meta property="og:site_name" content="{{ $meta['siteName'] }}">
        @if ($meta['image'])
            <meta property="og:image" content="{{ $meta['image'] }}">
        @endif
        @if ($meta['home'])
            <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'WebSite', 'name' => $meta['siteName'], 'url' => $meta['url']], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
        @endif
    @endisset
    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx'])
    <x-inertia::head />
</head>
<body>
    <x-inertia::app />
</body>
</html>
