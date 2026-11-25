<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CyberPost - Portal Berita Teknologi')</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --cp-bg: #121212;
            --cp-surface: #181818;
            --cp-surface-high: #242424;
            --cp-surface-hover: #2a2a2a;
            --cp-border: #282828;
            --cp-primary: #1DB954;
            --cp-primary-bright: #53e076;
            --cp-text-muted: #B3B3B3;
        }

        body {
            background-color: var(--cp-bg);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            padding-top: 235px; /* Disesuaikan dengan tinggi navbar baru yang lebih lega */
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 175px;
            }
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* HEADER & NAVBAR STYLES */
        .cp-header {
            background-color: rgba(17, 17, 17, 0.98);
            border-bottom: 1px solid var(--cp-border);
            z-index: 1030;
            transition: background-color 0.35s ease, backdrop-filter 0.35s ease, box-shadow 0.35s ease;
        }

        /* Efek Opacity & Glassmorphism saat Halaman di-Scroll */
        .cp-header.is-scrolled {
            background-color: rgba(17, 17, 17, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.45);
        }

        .cp-header.is-scrolled .cp-topbar {
            background-color: rgba(22, 22, 22, 0.75);
        }

        .cp-header.is-scrolled .cp-breaking-bar {
            background-color: rgba(20, 20, 20, 0.75);
        }

        .cp-topbar {
            background-color: #161616;
            border-bottom: 1px solid var(--cp-border);
            font-size: 0.75rem;
            color: var(--cp-text-muted);
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
            transition: background-color 0.35s ease;
        }

        /* Baris 2: Brand & Search diperluas margin atas-bawahnya */
        .cp-brand-row {
            padding-top: 1.35rem;
            padding-bottom: 1.35rem;
        }

        .cp-search-wrapper {
            background-color: rgba(31, 31, 31, 0.9);
            border: 1px solid #2c2c2c;
            border-radius: 50rem;
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
            transition: border-color 0.2s, background-color 0.2s;
        }

        .cp-search-wrapper:focus-within {
            border-color: var(--cp-primary);
            background-color: #242424;
        }

        .cp-search-wrapper input {
            background: transparent;
            border: none;
            color: #ffffff;
            font-size: 0.875rem;
        }

        .cp-search-wrapper input:focus {
            background: transparent;
            color: #ffffff;
            box-shadow: none;
        }

        .cp-search-wrapper input::placeholder {
            color: #7a7a7a;
        }

        .cp-user-pill {
            background-color: rgba(31, 31, 31, 0.9);
            border: 1px solid #2e2e2e;
            color: #ffffff;
            transition: all 0.2s;
        }

        .cp-user-pill:hover {
            background-color: #282828;
            border-color: var(--cp-primary);
            color: #ffffff;
        }

        /* Baris 3: Kategori diperluas margin atas-bawahnya */
        .cp-cat-bar {
            border-top: 1px solid rgba(255, 255, 255, 0.04);
            border-bottom: 1px solid var(--cp-border);
        }

        .nav-link-cp {
            color: #d4d4d4;
            font-size: 0.8125rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 1rem 0.25rem;
            margin-right: 1.65rem;
            text-decoration: none;
            position: relative;
            transition: color 0.2s;
            white-space: nowrap;
            display: inline-block;
        }

        .nav-link-cp:hover {
            color: var(--cp-primary);
        }

        .nav-link-cp.active {
            color: var(--cp-primary);
        }

        .nav-link-cp.active::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--cp-primary);
        }

        .btn-live-feed {
            background-color: rgba(29, 185, 84, 0.12);
            border: 1px solid rgba(29, 185, 84, 0.45);
            color: var(--cp-primary);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            transition: all 0.2s;
        }

        .btn-live-feed:hover {
            background-color: var(--cp-primary);
            color: #000000;
        }

        /* Baris 4: Breaking News Ticker */
        .cp-breaking-bar {
            background-color: #141414;
            font-size: 0.8rem;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
            transition: background-color 0.35s ease;
        }

        /* EXISTING COMPONENT STYLES */
        .cp-card {
            background-color: var(--cp-surface);
            border: 1px solid var(--cp-border);
            border-radius: 0.75rem;
            transition: background-color 0.25s ease, transform 0.25s ease, border-color 0.25s ease;
        }

        .cp-card-hover:hover {
            background-color: var(--cp-surface-high);
            border-color: #383838;
        }

        .cp-card-inner {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            border-radius: 0.75rem;
        }

        .cp-text-primary { color: var(--cp-primary) !important; }
        .cp-text-muted { color: var(--cp-text-muted) !important; }

        .btn-cp-primary {
            background-color: var(--cp-primary);
            color: #000000;
            font-weight: 700;
            border: none;
        }

        .btn-cp-primary:hover {
            background-color: var(--cp-primary-bright);
            color: #000000;
        }

        .btn-cp-outline {
            background-color: transparent;
            border: 1px solid var(--cp-border);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-cp-outline:hover {
            background-color: var(--cp-surface-high);
            border-color: var(--cp-primary);
            color: var(--cp-primary);
        }

        .badge-cp-primary {
            background-color: var(--cp-primary);
            color: #000000;
            font-weight: 700;
        }

        .badge-cp-subtle {
            background-color: rgba(29, 185, 84, 0.15);
            border: 1px solid rgba(29, 185, 84, 0.3);
            color: var(--cp-primary);
        }

        .cp-footer {
            background-color: #0e0e0e;
            border-top: 1px solid var(--cp-border);
        }

        .pagination .page-link {
            background-color: var(--cp-surface);
            border-color: var(--cp-border);
            color: #ffffff;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--cp-primary);
            border-color: var(--cp-primary);
            color: #000000;
            font-weight: 700;
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- FIXED HEADER & NAVBAR -->
    <header id="cpMainHeader" class="fixed-top cp-header">
        <!-- BARIS 1: TOP INFO BAR -->
        <div class="cp-topbar">
            <div class="container d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <span>{{ now()->translatedFormat('l, d M Y') }}</span>
                    <span class="text-secondary">|</span>
                    <span class="d-none d-sm-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined cp-text-primary" style="font-size: 15px;">partly_cloudy_day</span>
                        Bandung 26°C Cerah Berawan
                    </span>
                    <span class="text-secondary d-none d-md-inline">|</span>
                    <span class="cp-text-primary fw-semibold d-none d-md-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 15px;">trending_up</span>
                        USD/IDR Rp 16.240
                    </span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <span class="d-none d-sm-inline">Edisi Nasional <span class="text-secondary mx-1">|</span> Global</span>
                    <div class="d-flex align-items-center gap-2 text-secondary">
                        <a href="#" class="cp-text-muted text-decoration-none" title="Bagikan"><span class="material-symbols-outlined" style="font-size: 16px;">share</span></a>
                        <a href="#" class="cp-text-muted text-decoration-none" title="Edisi Cetak"><span class="material-symbols-outlined" style="font-size: 16px;">newspaper</span></a>
                        <a href="{{ route('tech-wire') }}" class="cp-text-muted text-decoration-none" title="Podcast & Wire"><span class="material-symbols-outlined" style="font-size: 16px;">podcasts</span></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARIS 2: BRAND LOGO, SEARCH BAR BESAR, & USER/AUTH ACTIONS -->
        <div class="cp-brand-row">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between gap-3">
                    <!-- Brand Logo -->
                    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold fs-4 font-display text-white flex-shrink-0" href="{{ route('home') }}">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 32px; height: 32px; background-color: var(--cp-primary); color: #000;">
                            <span class="material-symbols-outlined fs-5 fw-bold">terminal</span>
                        </span>
                        <span>Cyber<span class="cp-text-primary">Post</span></span>
                    </a>

                    <!-- Central Search Bar (Desktop) -->
                    <form action="{{ route('home') }}" method="GET" class="d-none d-lg-flex flex-grow-1 mx-4" style="max-width: 560px;" role="search">
                        <div class="input-group cp-search-wrapper px-3">
                            <span class="input-group-text bg-transparent border-0 p-0 pe-2">
                                <span class="material-symbols-outlined cp-text-muted fs-5">search</span>
                            </span>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control p-1" placeholder="Cari topik teknologi, kerentanan siber, atau nama tokoh...">
                        </div>
                    </form>

                    <!-- Right Action Buttons -->
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        <a href="{{ route('tech-wire') }}" class="btn btn-cp-primary rounded-pill px-4 py-2 small d-none d-sm-inline-block">
                            Langganan / Dukung Kami
                        </a>

                        @auth
                            <div class="dropdown">
                                <button class="btn cp-user-pill rounded-pill py-1 ps-1 pe-3 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="rounded-circle badge-cp-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </span>
                                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name }} - Redaksi</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary mt-2">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('dashboard.index') }}">
                                            <span class="material-symbols-outlined fs-6 cp-text-primary">dashboard</span> Dashboard Redaksi
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider border-secondary"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                                <span class="material-symbols-outlined fs-6">logout</span> Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="btn cp-user-pill rounded-pill py-2 ps-3 pe-4 d-flex align-items-center gap-2 small">
                                <span class="material-symbols-outlined fs-5 cp-text-primary">account_circle</span>
                                <span class="fw-semibold">Masuk / Redaksi</span>
                            </a>
                        @endauth

                        <!-- Mobile Menu Toggler -->
                        <button class="navbar-toggler border-secondary d-lg-none p-2 rounded-3" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="material-symbols-outlined text-white">menu</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARIS 3: CATEGORY NAVIGATION & LIVE API FEED PILL -->
        <nav class="navbar navbar-expand-lg cp-cat-bar py-0">
            <div class="container">
                <div class="collapse navbar-collapse" id="mainNavbar">
                    <!-- Search Bar (Khusus Mobile) -->
                    <form action="{{ route('home') }}" method="GET" class="d-lg-none my-3" role="search">
                        <div class="input-group cp-search-wrapper px-3">
                            <span class="input-group-text bg-transparent border-0 p-0 pe-2">
                                <span class="material-symbols-outlined cp-text-muted fs-5">search</span>
                            </span>
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control p-1" placeholder="Cari berita tech...">
                        </div>
                    </form>

                    <!-- Menu Kategori (Tanpa Overflow Vertikal) -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-lg-wrap">
                        <li class="nav-item">
                            <a class="nav-link-cp {{ request()->routeIs('home') && !request('category') && !request('tag') ? 'active' : '' }}" href="{{ route('home') }}">
                                BERANDA
                            </a>
                        </li>
                        @foreach (($categories ?? collect())->take(6) as $navCategory)
                            <li class="nav-item">
                                <a class="nav-link-cp {{ request()->is('kategori/' . $navCategory->slug) ? 'active' : '' }}"
                                   href="{{ route('categories.show', $navCategory) }}">
                                    {{ strtoupper($navCategory->name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tombol LIVE API FEED di Kanan -->
                    <div class="py-2 py-lg-0 flex-shrink-0">
                        <a href="{{ route('tech-wire') }}" class="btn btn-live-feed rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block" style="width: 7px; height: 7px; background-color: var(--cp-primary);"></span>
                            LIVE API FEED
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- BARIS 4: BREAKING NEWS TICKER -->
        <div class="cp-breaking-bar">
            <div class="container d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3 overflow-hidden">
                    <span class="badge badge-cp-primary rounded-pill px-3 py-1 text-uppercase flex-shrink-0">
                        BREAKING
                    </span>
                    <div class="text-truncate text-white-50 small">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none">
                            Pusat Kecerdasan Buatan Nasional Resmi Beroperasi di Bandung
                        </a>
                        <span class="mx-2 text-secondary">•</span>
                        <span>Kerentanan Zero-Day Ditemukan pada Infrastruktur Cloud Enterprise</span>
                        <span class="mx-2 text-secondary">•</span>
                        <span>Adopsi Arsitektur Micro-Framework Meningkat 45% di Kuartal Ini</span>
                    </div>
                </div>
                <div class="d-none d-md-flex align-items-center gap-2 text-secondary flex-shrink-0">
                    <button type="button" class="btn btn-link btn-sm p-0 cp-text-muted text-decoration-none" title="Sebelumnya">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </button>
                    <button type="button" class="btn btn-link btn-sm p-0 cp-text-muted text-decoration-none" title="Selanjutnya">
                        <span class="material-symbols-outlined fs-6">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <!-- MAIN CONTENT -->
    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('partials.alerts')
        </div>
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="cp-footer mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4 mb-4">
                <div class="col-lg-4">
                    <div class="fw-bold fs-4 text-uppercase font-display mb-2">
                        CYBER<span class="cp-text-primary">POST</span>
                    </div>
                    <p class="cp-text-muted small">
                        Portal jurnalisme teknologi &amp; keamanan siber independen. Menyajikan investigasi kerentanan sistem, kurasi inovasi AI, ekosistem cloud, dan feed berita teknologi dari API secara real-time.
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-uppercase fw-bold small mb-3">Kategori</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 cp-text-muted">
                        @foreach (($categories ?? collect())->take(5) as $footerCat)
                            <li>
                                <a href="{{ route('categories.show', $footerCat) }}" class="text-decoration-none cp-text-muted">
                                    {{ $footerCat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-uppercase fw-bold small mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 cp-text-muted">
                        <li><a href="{{ route('home') }}" class="text-decoration-none cp-text-muted">Beranda</a></li>
                        <li><a href="{{ route('tech-wire') }}" class="text-decoration-none cp-text-muted">Tech Wire API</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="text-decoration-none cp-text-muted">Login Redaksi</a></li>
                            <li><a href="{{ route('register') }}" class="text-decoration-none cp-text-muted">Daftar Penulis</a></li>
                        @else
                            <li><a href="{{ route('dashboard.index') }}" class="text-decoration-none cp-text-muted">Dashboard</a></li>
                        @endguest
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-uppercase fw-bold small mb-2">CyberBrief™ Wire</h6>
                    <p class="cp-text-muted small mb-3">Pantau berita teknologi &amp; keamanan siber global melalui DEV.to &amp; Hacker News API.</p>
                    <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-cp-primary rounded-pill px-4">
                        Buka Live Tech Wire →
                    </a>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-25 pt-3 d-flex flex-column flex-md-row justify-content-between align-items-center small cp-text-muted">
                <span>&copy; {{ date('Y') }} CyberPost Media Nusantara.</span>
                <span>Powered by DEV.to / HackerNews API &amp; Laravel + Bootstrap 5</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Efek Opacity Saat Scroll -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const header = document.getElementById('cpMainHeader');
            
            function handleScroll() {
                if (window.scrollY > 30) {
                    header.classList.add('is-scrolled');
                } else {
                    header.classList.remove('is-scrolled');
                }
            }

            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll(); // Cek posisi awal saat halaman dimuat
        });
    </script>

    @stack('scripts')
</body>
</html>