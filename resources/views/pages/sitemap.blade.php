<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
@php
    $lastmod = date('c', max(
        (int) @filemtime(config_path('portfolio.php')),
        (int) @filemtime(lang_path(app()->getLocale().'.json')),
    ));
@endphp
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    @foreach($projects as $project)
    <url>
        <loc>{{ route('projects.show', ['id' => $project['id']]) }}</loc>
        <lastmod>{{ $lastmod }}</lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.8</priority>
    </url>
    @endforeach
</urlset>
