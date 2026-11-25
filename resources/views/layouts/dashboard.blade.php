<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - CyberPost</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/portal.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    {{-- Top Console Navbar --}}
    <nav class="navbar navbar-dark dashboard-navbar sticky-top px-3 py-2">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-spotify-outline btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                <i class="bi bi-list"></i>
            </button>
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2 text-white" href="{{ route('dashboard.index') }}">
                <span class="cp-brand-mark" style="width: 30px; height: 30px; font-size: 0.85rem;">
                    <i class="bi bi-shield-shaded"></i>
                </span>
                <span>Cyber<span style="color: var(--cp-green);">Post</span> <span class="text-secondary fw-normal small d-none sm:inline">Console</span></span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2 gap-md-3">
            <a href="{{ route('home') }}" class="btn btn-spotify-outline btn-sm px-3" target="_blank">
                <i class="bi bi-globe2 me-1"></i>Lihat Portal
            </a>
            <div class="dropdown">
                <button class="btn btn-dark border-secondary-subtle btn-sm dropdown-toggle d-flex align-items-center gap-2 rounded-pill px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle" style="color: var(--cp-green);"></i>
                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                    <span class="badge rounded-pill text-uppercase" style="background-color: {{ Auth::user()->isAdmin() ? 'var(--cp-green)' : '#2e77d0' }}; color: {{ Auth::user()->isAdmin() ? '#000' : '#fff' }};">
                        {{ Auth::user()->role }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li>
                        <a class="dropdown-item" href="{{ route('dashboard.profile.edit') }}">
                            <i class="bi bi-person-gear me-2"></i>Profil Saya
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            {{-- Sidebar --}}
            <aside class="col-lg-2 offcanvas-lg offcanvas-start dashboard-sidebar p-3" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
                <div class="offcanvas-header d-lg-none px-0">
                    <h5 class="offcanvas-title fw-bold" id="sidebarMenuLabel">CyberPost Console</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
                </div>

                <div class="small text-uppercase text-secondary fw-bold mb-2 px-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">Redaksi</div>
                <ul class="nav flex-column mb-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}" href="{{ route('dashboard.index') }}">
                            <i class="bi bi-bar-chart-line me-2"></i>Analitik &amp; Ringkasan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.articles.*') ? 'active' : '' }}" href="{{ route('dashboard.articles.index') }}">
                            <i class="bi bi-newspaper me-2"></i>Kelola Berita
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.comments.*') ? 'active' : '' }}" href="{{ route('dashboard.comments.index') }}">
                            <i class="bi bi-chat-dots me-2"></i>Komentar
                        </a>
                    </li>
                </ul>

                @can('manage-categories-and-tags')
                    <div class="small text-uppercase text-secondary fw-bold mb-2 px-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">Administrator</div>
                    <ul class="nav flex-column mb-4">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard.api-news.*') ? 'active' : '' }}" href="{{ route('dashboard.api-news.index') }}">
                                <i class="bi bi-cloud-download me-2"></i>Impor API Berita
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard.categories.*') ? 'active' : '' }}" href="{{ route('dashboard.categories.index') }}">
                                <i class="bi bi-folder2-open me-2"></i>Kategori
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard.tags.*') ? 'active' : '' }}" href="{{ route('dashboard.tags.index') }}">
                                <i class="bi bi-tags me-2"></i>Tag Berita
                            </a>
                        </li>
                    </ul>
                @endcan

                <div class="small text-uppercase text-secondary fw-bold mb-2 px-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">Akun</div>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard.profile.*') ? 'active' : '' }}" href="{{ route('dashboard.profile.edit') }}">
                            <i class="bi bi-person-badge me-2"></i>Profil Saya
                        </a>
                    </li>
                </ul>
            </aside>

            {{-- Main Content --}}
            <main class="col-lg-10 p-3 p-md-4">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
