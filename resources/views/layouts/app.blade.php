@php
    $ownerData = $owner ?? config('portfolio.owner', []);
    $ownerName = $ownerData['name'] ?? 'Adama Traoré';
    $siteUrl = rtrim($ownerData['site_url'] ?? url('/'), '/');
    $rawTitle = trim($__env->yieldContent('title'));
    $pageTitle = $rawTitle !== ''
        ? (str_contains($rawTitle, $ownerName) ? $rawTitle : $rawTitle.' - '.$ownerName)
        : $ownerName.' - '.__('Software Engineer');
    $metaDesc = trim($__env->yieldContent('meta_description')) ?: __('Meta Description');
    $metaDesc = \Illuminate\Support\Str::limit($metaDesc, 158);
    $personId = $siteUrl.'/#person';
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            array_filter([
                '@type' => 'Person',
                '@id' => $personId,
                'name' => $ownerName,
                'givenName' => 'Adama',
                'familyName' => 'Traoré',
                'alternateName' => $ownerData['short_name'] ?? null,
                'jobTitle' => __('Software Engineer'),
                'description' => $metaDesc,
                'url' => $siteUrl,
                'image' => asset('images/adama.png'),
                'email' => isset($ownerData['email']) ? 'mailto:'.$ownerData['email'] : null,
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'BF',
                ],
                'alumniOf' => [
                    '@type' => 'CollegeOrUniversity',
                    'name' => 'Université Virtuelle du Burkina Faso (UVBF)',
                ],
                'knowsAbout' => [
                    'Laravel', 'Flutter', 'Node.js', 'PHP', 'PostgreSQL', 'REST API',
                    'OWASP', 'TailwindCSS', 'Firebase', 'Supabase', 'Docker', 'DevOps',
                ],
                'sameAs' => array_values(array_filter([
                    $ownerData['github'] ?? null,
                    $ownerData['linkedin'] ?? null,
                ])),
            ]),
            array_filter([
                '@type' => 'WebSite',
                '@id' => $siteUrl.'/#website',
                'url' => $siteUrl,
                'name' => $ownerName.' - '.__('Software Engineer'),
                'inLanguage' => ['fr', 'en'],
                'author' => ['@id' => $personId],
            ]),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <meta name="author" content="{{ $ownerName }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <meta name="theme-color" content="#0f172a">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Twitter Card -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $ownerName }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/adama.png') }}?v={{ @filemtime(public_path('images/adama.png')) }}">
    <meta property="og:image:alt" content="{{ $ownerName }} — {{ __('Software Engineer') }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $metaDesc }}">
    <meta name="twitter:image" content="{{ asset('images/adama.png') }}?v={{ @filemtime(public_path('images/adama.png')) }}">
    <meta name="twitter:image:alt" content="{{ $ownerName }} — {{ __('Software Engineer') }}">

    <!-- Favicons -->
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">

    <!-- Données structurées JSON-LD -->
    <script type="application/ld+json">{!! json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('structured_data')

    <!-- Polices -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css?ver=1.1" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script>
        if (localStorage.getItem('theme') === 'light') {
            document.documentElement.classList.add('theme-light');
        }
    </script>
</head>
<body class="bg-slate-900 text-slate-50 font-sans min-h-screen flex flex-col antialiased selection:bg-cyan-500 selection:text-white">
    <x-navbar :owner="$ownerData" />

    <main class="flex-1 px-4 sm:px-8 pt-[120px]">
        @yield('content')
    </main>

    <footer class="bg-slate-900 border-t border-white/10 text-slate-400 text-center py-6">
        <p>&copy; {{ date('Y') }} <span class="text-white font-semibold">{{ $ownerName }}</span>. {{ __('Built with passion.') }}</p>
    </footer>
</body>
</html>
