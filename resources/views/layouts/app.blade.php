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
            padding-top: 120px;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .cp-header {
            background-color: rgba(18, 18, 18, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--cp-border);
        }

        .cp-topbar {
            background-color: var(--cp-surface);
            border-bottom: 1px solid var(--cp-border);
            font-size: 0.75rem;
            color: var(--cp-text-muted);
        }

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

        .cp-search-input {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            color: #ffffff;
        }

        .cp-search-input:focus {
            background-color: var(--cp-surface-high);
            border-color: var(--cp-primary);
            color: #ffffff;
            box-shadow: none;
        }

        .nav-link-cp {
            color: var(--cp-text-muted);
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .nav-link-cp:hover, .nav-link-cp.active {
            color: var(--cp-primary);
            background-color: var(--cp-surface-high);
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
    <header class="fixed-top cp-header">
        <!-- Top Info Bar -->
        <div class="cp-topbar py-1">
            <div class="container d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <span>
                        <span class="material-symbols-outlined align-middle fs-6">calendar_today</span>
                        {{ now()->translatedFormat('l, d M Y') }}
                    </span>
                    <span class="text-secondary">|</span>
                    <a href="{{ route('tech-wire') }}" class="cp-text-primary fw-bold text-decoration-none d-flex align-items-center gap-1">
                        <span class="spinner-grow spinner-grow-sm" style="width: 0.45rem; height: 0.45rem;"></span> LIVE API FEED
                    </a>
                </div>
                <div class="d-none d-md-flex align-items-center gap-3">
                    <span>Bandung 26°C Cerah Berawan</span>
                    <span class="text-secondary">|</span>
                    <span class="cp-text-primary fw-semibold">TECH &amp; CYBERSECURITY PORTAL</span>
                </div>
            </div>
        </div>

        <!-- Main Navbar -->
        <nav class="navbar navbar-expand-lg py-2">
            <div class="container">
                <!-- Brand Logo -->
                <a class="navbar-brand d-flex align-items-center gap-1 fw-bold fs-4 text-uppercase font-display text-white" href="{{ route('home') }}">
                    CYBER<span class="cp-text-primary">POST</span>
                    <span class="rounded-circle d-inline-block" style="width: 8px; height: 8px; background-color: #53e076;"></span>
                </a>

                <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNavbar">
                    <!-- Menu Kategori Dinamis -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-1">
                        <li class="nav-item">
                            <a class="nav-link-cp {{ request()->routeIs('home') && !request('category') && !request('tag') ? 'active' : '' }}" href="{{ route('home') }}">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link-cp {{ request()->routeIs('tech-wire') ? 'active' : '' }}" href="{{ route('tech-wire') }}">
                                <span class="material-symbols-outlined fs-6 cp-text-primary">podcasts</span> Tech Wire API
                            </a>
                        </li>
                        @foreach (($categories ?? collect())->take(4) as $navCategory)
                            <li class="nav-item">
                                <a class="nav-link-cp {{ request()->is('kategori/' . $navCategory->slug) ? 'active' : '' }}"
                                   href="{{ route('categories.show', $navCategory) }}">
                                    {{ $navCategory->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Form Pencarian & Auth Button -->
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                        <form action="{{ route('home') }}" method="GET" class="d-flex" role="search">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text cp-search-input border-end-0 rounded-start-pill">
                                    <span class="material-symbols-outlined fs-6 cp-text-muted">search</span>
                                </span>
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control cp-search-input border-start-0 rounded-end-pill" placeholder="Cari berita tech...">
                            </div>
                        </form>

                        @auth
                            <a href="{{ route('dashboard.index') }}" class="btn btn-sm btn-cp-primary rounded-pill px-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-6">dashboard</span> Dashboard
                            </a>
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-cp-outline rounded-pill px-3">
                                    Keluar
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3 d-flex align-items-center gap-1">
                                <span class="material-symbols-outlined fs-6">login</span> Masuk
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-sm btn-cp-primary rounded-pill px-3">
                                Daftar
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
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
    @stack('scripts')
</body>
</html>