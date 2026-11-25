<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Redaksi - CyberPost')</title>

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
            --cp-border: #282828;
            --cp-primary: #1DB954;
            --cp-primary-bright: #53e076;
            --cp-text-muted: #B3B3B3;
            --sidebar-width: 260px;
            --topbar-height: 68px;
        }

        body {
            background-color: var(--cp-bg);
            color: #ffffff;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* TOPBAR DASHBOARD */
        .cp-dash-topbar {
            height: var(--topbar-height);
            background-color: rgba(17, 17, 17, 0.92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--cp-border);
            z-index: 1030;
        }

        /* SIDEBAR */
        .cp-sidebar {
            width: var(--sidebar-width);
            background-color: #141414;
            border-right: 1px solid var(--cp-border);
            position: fixed;
            top: var(--topbar-height);
            bottom: 0;
            left: 0;
            padding: 1.5rem 1rem;
            overflow-y: auto;
            z-index: 1020;
            transition: transform 0.3s ease;
        }

        .cp-sidebar-label {
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6e6e6e;
            padding: 0 0.75rem;
            margin-bottom: 0.5rem;
            margin-top: 1.25rem;
        }

        .cp-sidebar-label:first-child {
            margin-top: 0;
        }

        .cp-sidebar-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.9rem;
            border-radius: 0.65rem;
            color: var(--cp-text-muted);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 500;
            transition: all 0.2s ease;
            margin-bottom: 0.25rem;
            cursor: pointer;
        }

        .cp-sidebar-link:hover {
            background-color: var(--cp-surface-high);
            color: #ffffff;
        }

        .cp-sidebar-link.active {
            background-color: rgba(29, 185, 84, 0.14);
            color: var(--cp-primary);
            font-weight: 600;
            border: 1px solid rgba(29, 185, 84, 0.28);
        }

        .cp-sidebar-link .material-symbols-outlined {
            font-size: 1.2rem;
        }

        /* MAIN WORKSPACE */
        .cp-dash-main {
            margin-left: var(--sidebar-width);
            padding-top: calc(var(--topbar-height) + 2rem);
            padding-bottom: 3rem;
            padding-left: 2rem;
            padding-right: 2rem;
            min-height: 100vh;
        }

        @media (max-width: 991.98px) {
            .cp-sidebar {
                transform: translateX(-100%);
            }
            .cp-sidebar.show {
                transform: translateX(0);
            }
            .cp-dash-main {
                margin-left: 0;
                padding-top: calc(var(--topbar-height) + 1.5rem);
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }

        /* CARDS & COMPONENTS */
        .cp-card,
        .cp-dash-main .card {
            background-color: var(--cp-surface) !important;
            border: 1px solid var(--cp-border) !important;
            border-radius: 0.85rem;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .cp-card:hover {
            border-color: #363636 !important;
        }

        .cp-card-inner {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            border-radius: 0.65rem;
        }

        .cp-text-primary { color: var(--cp-primary) !important; }
        .cp-text-muted { color: var(--cp-text-muted) !important; }

        /* PENYERAGAMAN TOMBOL AKSI UTAMA (DI LUAR TABEL) */
        .cp-dash-main .btn-cp-primary,
        .cp-dash-main .btn-primary,
        .cp-dash-main .btn-success,
        .cp-dash-main .btn-wk-primary {
            background-color: var(--cp-primary) !important;
            color: #000000 !important;
            font-weight: 700 !important;
            border: none !important;
            border-radius: 50rem !important;
            padding: 0.55rem 1.35rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            transition: background-color 0.2s ease, transform 0.15s ease;
        }

        .cp-dash-main .btn-cp-primary:hover,
        .cp-dash-main .btn-primary:hover,
        .cp-dash-main .btn-success:hover,
        .cp-dash-main .btn-wk-primary:hover {
            background-color: var(--cp-primary-bright) !important;
            color: #000000 !important;
            transform: translateY(-1px);
        }

        .btn-cp-outline {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            color: #ffffff;
            font-weight: 600;
        }

        .btn-cp-outline:hover {
            border-color: var(--cp-primary);
            color: var(--cp-primary);
        }

        /* PERBAIKAN LATAR BELAKANG & TAMPILAN SEMUA TABEL ADMIN */
        .cp-dash-main .table {
            --bs-table-bg: #181818 !important;
            --bs-table-striped-bg: #1c1c1c !important;
            --bs-table-hover-bg: #222523 !important;
            --bs-table-border-color: #262626 !important;
            color: #f3f4f6 !important;
            margin-bottom: 0;
        }

        .cp-dash-main .table thead th {
            background-color: #141414 !important;
            color: #9ca3af !important;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 0.95rem 1rem !important;
            border-bottom: 1px solid #2c2c2c !important;
        }

        .cp-dash-main .table tbody td {
            background-color: transparent !important;
            padding: 0.95rem 1rem !important;
            vertical-align: middle;
            border-bottom: 1px solid #242424 !important;
        }

        .cp-dash-main .table tbody tr:hover td {
            background-color: rgba(29, 185, 84, 0.04) !important;
        }

        /* BADGE HEADLINE HIJAU (SEPERTI TOMBOL HIJAU KECIL) */
        .cp-headline-pill {
            background-color: var(--cp-primary) !important;
            color: #000000 !important;
            font-weight: 700 !important;
            font-size: 0.68rem !important;
            padding: 0.22rem 0.65rem !important;
            border-radius: 50rem !important;
            display: inline-flex !important;
            align-items: center;
            gap: 0.25rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            margin-right: 0.35rem;
            box-shadow: 0 2px 8px rgba(29, 185, 84, 0.25);
        }

        /* KHUSUS TOMBOL AKSI DI DALAM TABEL (LIHAT, EDIT, SETUJUI, HAPUS) */
        .cp-dash-main table .btn {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
            border-radius: 0.55rem !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            transition: all 0.2s ease !important;
            transform: none !important;
        }

        .cp-dash-main table .btn .material-symbols-outlined {
            font-size: 1.15rem !important;
            line-height: 1 !important;
            display: block !important;
        }

        /* Tombol Lihat / Preview (Biru-Cyan Lembut) */
        .cp-dash-main table .btn-table-view {
            background-color: rgba(56, 189, 248, 0.12) !important;
            border: 1px solid rgba(56, 189, 248, 0.35) !important;
            color: #38bdf8 !important;
        }
        .cp-dash-main table .btn-table-view:hover {
            background-color: #38bdf8 !important;
            color: #000000 !important;
        }

        /* Tombol Edit / Setujui (Hijau CyberPost) */
        .cp-dash-main table .btn-table-edit {
            background-color: rgba(29, 185, 84, 0.14) !important;
            border: 1px solid rgba(29, 185, 84, 0.4) !important;
            color: var(--cp-primary) !important;
        }
        .cp-dash-main table .btn-table-edit:hover {
            background-color: var(--cp-primary) !important;
            color: #000000 !important;
        }

        /* Tombol Hapus (Merah Lembut) */
        .cp-dash-main table .btn-table-delete {
            background-color: rgba(239, 68, 68, 0.14) !important;
            border: 1px solid rgba(239, 68, 68, 0.4) !important;
            color: #f87171 !important;
        }
        .cp-dash-main table .btn-table-delete:hover {
            background-color: #ef4444 !important;
            color: #ffffff !important;
        }

        /* Jarak rapi antar tombol di kolom Aksi */
        .cp-dash-main table td:last-child {
            white-space: nowrap;
        }
        .cp-dash-main table td:last-child > a,
        .cp-dash-main table td:last-child > button,
        .cp-dash-main table td:last-child > form {
            display: inline-block;
            vertical-align: middle;
            margin-left: 0.25rem;
        }

        .badge-cp-primary {
            background-color: var(--cp-primary);
            color: #000000;
            font-weight: 700;
        }

        .badge-cp-subtle {
            background-color: rgba(29, 185, 84, 0.14);
            border: 1px solid rgba(29, 185, 84, 0.3);
            color: var(--cp-primary);
        }

        .cp-stat-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.65rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(29, 185, 84, 0.12);
            color: var(--cp-primary);
            border: 1px solid rgba(29, 185, 84, 0.25);
        }

        /* FORM CONTROLS DARK MODE UNTUK HALAMAN EDIT/TAMBAH */
        .cp-dash-main .form-control,
        .cp-dash-main .form-select {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            color: #ffffff;
            border-radius: 0.65rem;
        }

        .cp-dash-main .form-control:focus,
        .cp-dash-main .form-select:focus {
            background-color: var(--cp-surface-high);
            border-color: var(--cp-primary);
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(29, 185, 84, 0.15);
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- FIXED TOPBAR -->
    <header class="fixed-top cp-dash-topbar px-3 px-lg-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <!-- Mobile Sidebar Toggle -->
            <button class="btn btn-cp-outline btn-sm d-lg-none p-1" type="button" onclick="document.getElementById('cpSidebar').classList.toggle('show')">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <!-- Brand Logo -->
            <a class="d-flex align-items-center gap-2 fw-bold fs-4 font-display text-white text-decoration-none" href="{{ route('dashboard.index') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background-color: var(--cp-primary); color: #000;">
                    <span class="material-symbols-outlined fs-5 fw-bold">terminal</span>
                </span>
                <span>Cyber<span class="cp-text-primary">Post</span></span>
            </a>
        </div>

        <!-- Right Actions -->
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm btn-cp-outline rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6 cp-text-primary">language</span>
                <span>Lihat Portal</span>
            </a>

            <!-- User Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-cp-outline rounded-pill py-1 ps-1 pe-3 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="rounded-circle badge-cp-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; font-size: 0.75rem;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AK', 0, 2)) }}
                    </span>
                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name ?? 'Alya Kusuma' }}</span>
                    <span class="badge badge-cp-primary rounded-pill text-uppercase" style="font-size: 0.65rem;">
                        {{ auth()->user()->role ?? 'ADMIN' }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary mt-2">
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" 
                           href="{{ Route::has('dashboard.profile.edit') ? route('dashboard.profile.edit') : (Route::has('profile.edit') ? route('profile.edit') : url('/dashboard/profile')) }}">
                            <span class="material-symbols-outlined fs-6 cp-text-primary">person</span> Profil Saya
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
        </div>
    </header>

    <!-- SIDEBAR NAVIGATION -->
    <aside id="cpSidebar" class="cp-sidebar">
        <div class="cp-sidebar-label">Redaksi</div>
        
        <a href="{{ route('dashboard.index') }}" 
           class="cp-sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <span class="material-symbols-outlined">analytics</span>
            <span>Analitik &amp; Ringkasan</span>
        </a>

        <a href="{{ Route::has('dashboard.articles.index') ? route('dashboard.articles.index') : url('/dashboard/articles') }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/articles*') || request()->is('dashboard/berita*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">article</span>
            <span>Kelola Berita</span>
        </a>

        <a href="{{ Route::has('dashboard.comments.index') ? route('dashboard.comments.index') : url('/dashboard/comments') }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/comments*') || request()->is('dashboard/komentar*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">forum</span>
            <span>Komentar</span>
            @if(($pendingCommentsCount ?? $totalComments ?? 0) > 0)
                <span class="badge badge-cp-subtle rounded-pill ms-auto">
                    {{ $pendingCommentsCount ?? $totalComments }}
                </span>
            @endif
        </a>

        @if(auth()->check() && (strtolower(auth()->user()->role ?? '') === 'admin' || (auth()->user()->is_admin ?? true)))
            <div class="cp-sidebar-label">Administrator</div>
            
            <a href="{{ Route::has('dashboard.import.index') ? route('dashboard.import.index') : (Route::has('dashboard.news-import.index') ? route('dashboard.news-import.index') : (Route::has('tech-wire') ? route('tech-wire') : url('/dashboard/import'))) }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/import*') || request()->is('dashboard/news-import*') || request()->is('dashboard/api*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">cloud_sync</span>
                <span>Impor API Berita</span>
            </a>

            <a href="{{ Route::has('dashboard.categories.index') ? route('dashboard.categories.index') : url('/dashboard/categories') }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/categories*') || request()->is('dashboard/kategori*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">folder_open</span>
                <span>Kategori</span>
            </a>

            <a href="{{ Route::has('dashboard.tags.index') ? route('dashboard.tags.index') : url('/dashboard/tags') }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/tags*') || request()->is('dashboard/tag*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">sell</span>
                <span>Tag Berita</span>
            </a>
        @endif

        <div class="cp-sidebar-label">Akun</div>
        
        <a href="{{ Route::has('dashboard.profile.edit') ? route('dashboard.profile.edit') : (Route::has('profile.edit') ? route('profile.edit') : url('/dashboard/profile')) }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/profile*') || request()->is('profile*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">badge</span>
            <span>Profil Saya</span>
        </a>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="cp-dash-main" data-is-analytics="{{ request()->routeIs('dashboard.index') ? 'true' : 'false' }}">
        <div class="container-fluid px-0">
            @includeIf('partials.alerts')
            @yield('content')
        </div>
    </main>

    <!-- Bootstrap 5.3 Bundle JS & Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <!-- SCRIPT OTOMATIS: JUDUL, TOMBOL AKSI HIJAU, IKON TABEL SESUAI KONTEKS, & BADGE HEADLINE -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const mainArea = document.querySelector('.cp-dash-main');
            if (!mainArea) return;

            const isAnalyticsPage = mainArea.getAttribute('data-is-analytics') === 'true';
            const currentPath = window.location.pathname;

            // 1. Warnai kata pertama judul halaman (h1) menjadi hijau di semua halaman KECUALI Analitik & Ringkasan
            if (!isAnalyticsPage) {
                const pageHeading = mainArea.querySelector('h1');
                if (pageHeading && !pageHeading.querySelector('.cp-text-primary')) {
                    const text = pageHeading.textContent.trim();
                    const spaceIndex = text.indexOf(' ');
                    if (spaceIndex !== -1) {
                        const firstWord = text.substring(0, spaceIndex);
                        const restOfTitle = text.substring(spaceIndex);
                        pageHeading.innerHTML = `<span class="cp-text-primary">${firstWord}</span>${restOfTitle}`;
                    } else if (text.length > 0) {
                        pageHeading.innerHTML = `<span class="cp-text-primary">${text}</span>`;
                    }
                }
            }

            // 2. Seragamkan tombol aksi utama di LUAR tabel menjadi pil hijau penuh
            const outerButtons = mainArea.querySelectorAll('button[type="submit"], a.btn');
            outerButtons.forEach(function (btn) {
                if (btn.closest('table')) return;

                const isSecondaryOrDanger = btn.classList.contains('btn-danger') ||
                                            btn.classList.contains('btn-outline-danger') ||
                                            btn.classList.contains('btn-warning') ||
                                            btn.classList.contains('btn-outline-warning') ||
                                            btn.classList.contains('btn-secondary') ||
                                            btn.classList.contains('btn-outline-secondary') ||
                                            btn.classList.contains('btn-cp-outline') ||
                                            btn.classList.contains('btn-dark');

                if (!isSecondaryOrDanger) {
                    btn.classList.add('btn-cp-primary');
                }
            });

            // 3. Ubah teks "Headline" pada tabel Kelola Berita menjadi pil hijau seperti tombol
            const tableCells = mainArea.querySelectorAll('table td');
            tableCells.forEach(function (td) {
                td.querySelectorAll('span, small, div, badge').forEach(function (el) {
                    if (el.children.length === 0 && el.textContent.trim().toLowerCase() === 'headline') {
                        el.className = 'cp-headline-pill';
                        el.innerHTML = '<span class="material-symbols-outlined" style="font-size: 13px;">star</span> Headline';
                    }
                });
            });

            // 4. Berikan ikon yang tepat & warna proporsional pada setiap tombol aksi di dalam tabel
            const actionCells = mainArea.querySelectorAll('table td:last-child');
            actionCells.forEach(function (cell) {
                const buttons = cell.querySelectorAll('a, button');
                buttons.forEach(function (btn, index) {
                    btn.classList.add('btn');

                    const href = (btn.getAttribute('href') || '').toLowerCase();
                    const titleAttr = (btn.getAttribute('title') || btn.getAttribute('aria-label') || '').toLowerCase();
                    const rawText = btn.textContent.trim().toLowerCase();
                    const formMethod = btn.closest('form')?.querySelector('input[name="_method"]')?.value?.toUpperCase() || '';

                    // Deteksi jenis aksi: Hapus, Lihat/Preview, Setujui, atau Edit
                    const isDelete = formMethod === 'DELETE' ||
                                     btn.classList.contains('btn-danger') ||
                                     btn.classList.contains('btn-outline-danger') ||
                                     titleAttr.includes('hapus') ||
                                     titleAttr.includes('delete') ||
                                     rawText.includes('hapus');

                    const isView = (!isDelete) && (
                                     btn.getAttribute('target') === '_blank' ||
                                     titleAttr.includes('lihat') ||
                                     titleAttr.includes('detail') ||
                                     titleAttr.includes('preview') ||
                                     rawText.includes('lihat') ||
                                     (buttons.length >= 3 && index === 0)
                                   );

                    const isApprove = (!isDelete && !isView) && (
                                        currentPath.includes('comment') ||
                                        currentPath.includes('komentar') ||
                                        titleAttr.includes('setujui') ||
                                        titleAttr.includes('approve') ||
                                        rawText.includes('setujui')
                                      );

                    if (isDelete) {
                        btn.classList.add('btn-table-delete');
                        btn.setAttribute('title', btn.getAttribute('title') || 'Hapus');
                        btn.innerHTML = '<span class="material-symbols-outlined">delete</span>';
                    } else if (isView) {
                        btn.classList.add('btn-table-view');
                        btn.setAttribute('title', btn.getAttribute('title') || 'Lihat Berita');
                        btn.innerHTML = '<span class="material-symbols-outlined">visibility</span>';
                    } else if (isApprove) {
                        btn.classList.add('btn-table-edit');
                        btn.setAttribute('title', btn.getAttribute('title') || 'Setujui Komentar');
                        btn.innerHTML = '<span class="material-symbols-outlined">check_circle</span>';
                    } else {
                        // Ikon Edit disesuaikan dengan halaman tabelnya
                        let editIcon = 'edit_square';
                        if (currentPath.includes('categor') || currentPath.includes('kategori')) {
                            editIcon = 'drive_file_rename_outline';
                        } else if (currentPath.includes('tag')) {
                            editIcon = 'sell';
                        }
                        btn.classList.add('btn-table-edit');
                        btn.setAttribute('title', btn.getAttribute('title') || 'Edit');
                        btn.innerHTML = `<span class="material-symbols-outlined">${editIcon}</span>`;
                    }
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>