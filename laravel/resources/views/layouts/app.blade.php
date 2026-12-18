@php
    $seo = config('seo', []);
    $siteName = $seo['site_name'] ?? config('app.name', 'Barterin');
    $decodeSection = static fn (string $value): string => html_entity_decode($value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $pageTitle = trim($decodeSection($__env->yieldContent('title'))) ?: ($seo['default_title'] ?? $siteName);
    $pageDescription = trim($decodeSection($__env->yieldContent('meta_description'))) ?: ($seo['default_description'] ?? '');
    $pageCanonical = trim($decodeSection($__env->yieldContent('canonical')));
    $pageRobots = trim($decodeSection($__env->yieldContent('robots'))) ?: ($seo['robots'] ?? 'index, follow, max-image-preview:large');
    $pageOgType = trim($decodeSection($__env->yieldContent('og_type'))) ?: 'website';

    $pageOgImage = trim($decodeSection($__env->yieldContent('og_image')));
    $defaultImage = $seo['default_image'] ?? 'images/og-default.png';

    if ($pageOgImage === '') {
        $pageOgImage = str_starts_with($defaultImage, 'http://') || str_starts_with($defaultImage, 'https://')
            ? $defaultImage
            : asset($defaultImage);
    }

    $pageOgUrl = $pageCanonical !== '' ? $pageCanonical : url()->current();
    $seoLocale = $seo['locale'] ?? 'id_ID';
    $twitterHandle = $seo['twitter_handle'] ?? '';
    $themeColor = $seo['theme_color'] ?? '#1e4fa3';

    $stylesheetPath = public_path('css/programs.css');
    $cssVersion = is_file($stylesheetPath) ? filemtime($stylesheetPath) : '1';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">

    @if ($pageCanonical !== '')
        <link rel="canonical" href="{{ $pageCanonical }}">
    @endif

    <meta name="robots" content="{{ $pageRobots }}">
    <meta name="theme-color" content="{{ $themeColor }}">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" sizes="32x32">

    <meta property="og:type" content="{{ $pageOgType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:locale" content="{{ $seoLocale }}">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $pageDescription }}">
    <meta property="og:url" content="{{ $pageOgUrl }}">
    <meta property="og:image" content="{{ $pageOgImage }}">
    <meta property="og:image:alt" content="{{ $pageTitle }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $pageTitle }}">
    <meta name="twitter:description" content="{{ $pageDescription }}">
    <meta name="twitter:image" content="{{ $pageOgImage }}">
    @if ($twitterHandle !== '')
        <meta name="twitter:site" content="{{ $twitterHandle }}">
    @endif

    <link rel="stylesheet" href="{{ asset('css/programs.css') }}?v={{ $cssVersion }}">
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="site-header {{ request()->routeIs('home') ? 'site-header-home' : '' }}">
        <div class="site-header-inner">
            <a class="site-brand" href="{{ url('/') }}" aria-label="{{ $siteName }} — Beranda">
                <span class="site-brand-mark" aria-hidden="true">↔</span>
                <span class="site-brand-text">
                    <span class="site-brand-name">{{ $siteName }}</span>
                    <span class="site-brand-tagline">{{ request()->routeIs('home') ? 'Tukar barang, bukan uang' : 'Program Lingkungan & Sosial' }}</span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Navigasi utama">
                @if (request()->routeIs('home'))
                    <ul>
                        <li><a href="{{ route('home') }}" aria-current="page">Beranda</a></li>
                        <li><a href="#barang">Jelajahi</a></li>
                        <li><a href="#cara-kerja">Cara Kerja</a></li>
                        <li><a href="{{ route('programs.index') }}">Program</a></li>
                        <li><a class="nav-cta" href="{{ route('users.create') }}">Gabung</a></li>
                    </ul>
                @else
                    <ul>
                        <li>
                            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('programs.index') }}" @if (request()->routeIs('programs.index', 'programs.show', 'programs.edit')) aria-current="page" @endif>Program</a>
                        </li>
                        <li>
                            <a class="nav-cta" href="{{ route('programs.create') }}" @if (request()->routeIs('programs.create')) aria-current="page" @endif>Tambah Program</a>
                        </li>
                    </ul>
                @endif
            </nav>
        </div>
    </header>

    <main id="main-content" class="page {{ request()->routeIs('home') ? 'home-page' : '' }}" tabindex="-1">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="site-footer-inner">
            <div class="site-footer-brand-block">
                <p class="site-footer-brand">{{ $siteName }}</p>
                <p>{{ request()->routeIs('home') ? 'Temukan nilai baru dari barang yang kamu miliki.' : 'Program lingkungan dan sosial untuk pembelajaran Pemrograman Web.' }}</p>
            </div>

            <nav aria-label="Navigasi footer">
                <ul class="site-footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('programs.index') }}">Program</a></li>
                    <li><a href="{{ route('programs.create') }}">Tambah Program</a></li>
                </ul>
            </nav>

            <p class="site-footer-copy">&copy; {{ date('Y') }} {{ $siteName }}. Dibangun dengan Laravel.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
