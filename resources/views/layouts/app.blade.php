<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CyberPost - Tech & Cybersecurity News')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    {{-- Modern Seamless Navbar --}}
    <nav class="navbar navbar-expand-lg cp-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white" href="{{ route('home') }}">
                <span class="cp-brand-mark">
                    <i class="bi bi-shield-shaded"></i>
                </span>
                <span class="fs-5 tracking-tight">Cyber<span style="color: var(--cp-green);">Post</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-1 ms-lg-3">
                    <li class="nav-item">
                        <a class="nav-link cp-nav-pill {{ request()->routeIs('home') && !request('category') && !request('tag') ? 'active' : '' }}" href="{{ route('home') }}">
                            Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link cp-nav-pill {{ request()->routeIs('tech-wire') ? 'active' : '' }}" href="{{ route('tech-wire') }}">
                            <i class="bi bi-broadcast me-1" style="color: var(--cp-green);"></i>Tech Wire API
                        </a>
                    </li>
                    @foreach (($categories ?? collect())->take(4) as $navCategory)
                        <li class="nav-item">
                            <a class="nav-link cp-nav-pill {{ request()->is('kategori/' . $navCategory->slug) ? 'active' : '' }}"
                               href="{{ route('categories.show', $navCategory) }}">
                                {{ $navCategory->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <form action="{{ route('home') }}" method="GET" class="d-flex me-lg-3 mb-2 mb-lg-0" role="search">
                    <div class="input-group input-group-sm cp-search-pill">
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari berita teknologi..." aria-label="Cari berita teknologi">
                        <button class="btn btn-link text-secondary px-2" type="submit" aria-label="Cari">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard.index') }}" class="btn btn-spotify btn-sm px-3">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-spotify-outline btn-sm px-3">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-spotify-outline btn-sm px-3">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-spotify btn-sm px-3">
                            Daftar Penulis
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    {{-- Main Content --}}
    <main class="flex-grow-1 py-4">
        <div class="container">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    {{-- Seamless Footer --}}
    <footer class="py-4 mt-5 border-top" style="background-color: var(--cp-bg-deep); border-color: var(--cp-border) !important;">
        <div class="container">
            <div class="row gy-3 align-items-center">
                <div class="col-md-7">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="cp-brand-mark" style="width: 26px; height: 26px; font-size: 0.75rem;">
                            <i class="bi bi-shield-shaded"></i>
                        </span>
                        <span class="fw-bold text-white">Cyber<span style="color: var(--cp-green);">Post</span></span>
                    </div>
                    <p class="text-secondary small mb-0">
                        Portal intelijen berita teknologi, keamanan siber, kerentanan sistem, AI, dan ekosistem open source modern.
                    </p>
                </div>
                <div class="col-md-5 text-md-end small text-secondary">
                    &copy; {{ date('Y') }} CyberPost &bull; Tech &amp; Cybersecurity Media
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
