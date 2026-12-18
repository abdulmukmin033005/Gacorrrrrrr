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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Space+Grotesk:wght@400;500;600;700&display=swap">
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
                    <span class="site-brand-tagline">Tukar barang, bukan uang</span>
                </span>
            </a>

            <nav class="site-nav" aria-label="Navigasi utama">
                @if (request()->routeIs('home'))
                    <ul>
                        <li><a href="{{ route('home') }}" aria-current="page">Beranda</a></li>
                        <li><a href="#barang">Jelajahi</a></li>
                        <li><a href="#cara-kerja">Cara Kerja</a></li>
                        <li><a href="{{ route('programs.index') }}">Katalog</a></li>
                        @if (auth()->user()?->isAdmin())
                            <li><a href="{{ route('users.index') }}">Kelola Anggota</a></li>
                        @endif
                        @auth
                            @php
                                $pendingOfferCount = \App\Models\BarterOffer::query()
                                    ->where('status', 'pending')
                                    ->whereHas('program', fn ($q) => $q->where('user_id', auth()->id()))
                                    ->count();
                            @endphp
                            <li>
                                <a href="{{ route('activity.index') }}">
                                    Aktivitas
                                    @if ($pendingOfferCount > 0)
                                        <span class="nav-badge">{{ $pendingOfferCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li><a href="{{ route('profile.edit') }}">Profil</a></li>
                            <li>
                                <form class="nav-logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="nav-btn-ghost" type="submit">Keluar</button>
                                </form>
                            </li>
                            <li><a class="nav-cta" href="{{ route('programs.create') }}">Pasang Barang</a></li>
                        @else
                            <li><a href="{{ route('login') }}">Masuk</a></li>
                            <li><a class="nav-cta" href="{{ route('users.create') }}">Gabung</a></li>
                        @endauth
                    </ul>
                @else
                    <ul>
                        <li>
                            <a href="{{ route('home') }}" @if (request()->routeIs('home')) aria-current="page" @endif>Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('programs.index') }}" @if (request()->routeIs('programs.index', 'programs.show', 'programs.edit')) aria-current="page" @endif>Katalog</a>
                        </li>
                        @auth
                            @php
                                $pendingOfferCount = \App\Models\BarterOffer::query()
                                    ->where('status', 'pending')
                                    ->whereHas('program', fn ($q) => $q->where('user_id', auth()->id()))
                                    ->count();
                            @endphp
                            <li>
                                <a href="{{ route('activity.index') }}" @if (request()->routeIs('activity.*')) aria-current="page" @endif>
                                    Aktivitas
                                    @if ($pendingOfferCount > 0)
                                        <span class="nav-badge">{{ $pendingOfferCount }}</span>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif>Profil</a>
                            </li>
                        @endauth
                        @if (auth()->user()?->isAdmin())
                            <li>
                                <a href="{{ route('users.index') }}" @if (request()->routeIs('users.index', 'users.edit')) aria-current="page" @endif>Kelola Anggota</a>
                            </li>
                        @endif
                        @auth
                            <li>
                                <form class="nav-logout-form" action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="nav-btn-ghost" type="submit">Keluar</button>
                                </form>
                            </li>
                        @else
                            <li>
                                <a href="{{ route('login') }}" @if (request()->routeIs('login')) aria-current="page" @endif>Masuk</a>
                            </li>
                            <li>
                                <a href="{{ route('users.create') }}" @if (request()->routeIs('users.create')) aria-current="page" @endif>Gabung</a>
                            </li>
                        @endauth
                        <li>
                            <a class="nav-cta" href="{{ route('programs.create') }}" @if (request()->routeIs('programs.create')) aria-current="page" @endif>Pasang Barang</a>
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
                <p>Temukan nilai baru dari barang yang kamu miliki.</p>
            </div>

            <nav aria-label="Navigasi footer">
                <ul class="site-footer-links">
                    <li><a href="{{ url('/') }}">Beranda</a></li>
                    <li><a href="{{ route('programs.index') }}">Katalog</a></li>
                    <li><a href="{{ route('programs.create') }}">Pasang Barang</a></li>
                    @if (auth()->user()?->isAdmin())
                        <li><a href="{{ route('users.index') }}">Kelola Anggota</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                    @endif
                </ul>
            </nav>

            <p class="site-footer-copy">&copy; {{ date('Y') }} {{ $siteName }}. Dibangun dengan Laravel.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
