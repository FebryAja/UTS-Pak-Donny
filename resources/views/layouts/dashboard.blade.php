<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="dark" data-cp-theme="dark">
<head>
    <script>
        (function () {
            try {
                var savedTheme = localStorage.getItem('cyberpost_theme') || 'dark';
                document.documentElement.setAttribute('data-bs-theme', savedTheme);
                document.documentElement.setAttribute('data-cp-theme', savedTheme);
            } catch (e) {}
        })();
    </script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', app()->getLocale() === 'en' ? 'Editorial Dashboard - CyberPost' : 'Dashboard Redaksi - CyberPost')</title>

    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root,
        [data-cp-theme="dark"] {
            --cp-bg: #121212;
            --cp-surface: #181818;
            --cp-surface-high: #242424;
            --cp-border: #282828;
            --cp-primary: #1DB954;
            --cp-primary-bright: #53e076;
            --cp-text-main: #ffffff;
            --cp-text-muted: #B3B3B3;
            --cp-topbar-bg: rgba(17, 17, 17, 0.92);
            --cp-sidebar-bg: #141414;
            --sidebar-width: 260px;
            --topbar-height: 68px;
        }

        [data-cp-theme="light"] {
            --cp-bg: #f4f6f8;
            --cp-surface: #ffffff;
            --cp-surface-high: #eef1f4;
            --cp-border: #dde2e7;
            --cp-primary: #16a34a;
            --cp-primary-bright: #15803d;
            --cp-text-main: #111827;
            --cp-text-muted: #4b5563;
            --cp-topbar-bg: rgba(255, 255, 255, 0.95);
            --cp-sidebar-bg: #ffffff;
            --sidebar-width: 260px;
            --topbar-height: 68px;
        }

        body {
            background-color: var(--cp-bg);
            color: var(--cp-text-main);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        .cp-markdown-body {
            color: var(--cp-text-main);
            line-height: 1.8;
            overflow-wrap: anywhere;
        }
        .cp-markdown-body > :first-child { margin-top: 0; }
        .cp-markdown-body h1,
        .cp-markdown-body h2,
        .cp-markdown-body h3,
        .cp-markdown-body h4 {
            color: var(--cp-text-main);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            line-height: 1.3;
            margin: 1.5em 0 0.65em;
        }
        .cp-markdown-body a { color: var(--cp-primary); }
        .cp-markdown-body blockquote {
            border-left: 4px solid var(--cp-primary);
            color: var(--cp-text-muted);
            margin: 1.25rem 0;
            padding: 0.25rem 1rem;
        }
        .cp-markdown-body code {
            background: var(--cp-surface-high);
            border-radius: 0.25rem;
            padding: 0.1em 0.3em;
        }
        .cp-markdown-body pre {
            background: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            border-radius: 0.75rem;
            overflow-x: auto;
            padding: 1rem;
        }
        .cp-markdown-body pre code { background: transparent; padding: 0; }
        .cp-markdown-body img { border-radius: 0.5rem; height: auto; max-width: 100%; }
        .cp-markdown-body table {
            border-collapse: collapse;
            display: block;
            max-width: 100%;
            overflow-x: auto;
        }
        .cp-markdown-body th,
        .cp-markdown-body td {
            border: 1px solid var(--cp-border);
            padding: 0.5rem 0.75rem;
        }

        h1, h2, h3, h4, h5, h6, .font-display {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .cp-dash-topbar {
            height: var(--topbar-height);
            background-color: var(--cp-topbar-bg);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--cp-border);
            z-index: 1030;
        }

        .cp-sidebar {
            width: var(--sidebar-width);
            background-color: var(--cp-sidebar-bg);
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

        .cp-badge-category {
            background-color: rgba(29, 185, 84, 0.15);
            border: 1px solid rgba(29, 185, 84, 0.3);
            color: var(--cp-primary);
            font-weight: 600;
        }

        .cp-dash-main .btn-cp-primary,
        .cp-dash-main .btn-primary,
        .cp-dash-main .btn-success,
        .cp-dash-main .btn-wk-primary,
        .cp-dash-main .btn-spotify {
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
        .cp-dash-main .btn-wk-primary:hover,
        .cp-dash-main .btn-spotify:hover {
            background-color: var(--cp-primary-bright) !important;
            color: #000000 !important;
            transform: translateY(-1px);
        }

        .btn-cp-outline,
        .btn-spotify-outline {
            background-color: var(--cp-surface-high);
            border: 1px solid var(--cp-border);
            color: #ffffff;
            font-weight: 600;
            border-radius: 50rem;
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .btn-cp-outline:hover,
        .btn-spotify-outline:hover {
            border-color: var(--cp-primary);
            color: var(--cp-primary);
        }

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

        .cp-dash-main table .btn {
            width: 34px !important;
            height: 34px !important;
            padding: 0 !important;
            border-radius: 50% !important;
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

        .cp-dash-main table .btn-table-view {
            background-color: rgba(56, 189, 248, 0.12) !important;
            border: 1px solid rgba(56, 189, 248, 0.35) !important;
            color: #38bdf8 !important;
        }
        .cp-dash-main table .btn-table-view:hover {
            background-color: #38bdf8 !important;
            color: #000000 !important;
        }

        .cp-dash-main table .btn-table-edit {
            background-color: var(--cp-primary) !important;
            border: 1px solid var(--cp-primary) !important;
            color: #000000 !important;
        }
        .cp-dash-main table .btn-table-edit:hover {
            background-color: var(--cp-primary-bright) !important;
            border-color: var(--cp-primary-bright) !important;
            color: #000000 !important;
        }

        .cp-dash-main table .btn-table-delete {
            background-color: rgba(239, 68, 68, 0.14) !important;
            border: 1px solid rgba(239, 68, 68, 0.4) !important;
            color: #f87171 !important;
        }
        .cp-dash-main table .btn-table-delete:hover {
            background-color: #ef4444 !important;
            color: #ffffff !important;
        }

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

        /* Light Mode Overrides untuk Dashboard Redaksi */
        [data-cp-theme="light"] .text-white {
            color: #111827 !important;
        }
        [data-cp-theme="light"] .cp-sidebar-link:hover {
            background-color: #f1f5f9;
            color: #111827;
        }
        [data-cp-theme="light"] .cp-card,
        [data-cp-theme="light"] .cp-dash-main .card {
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        [data-cp-theme="light"] .cp-card:hover {
            border-color: #cbd5e1 !important;
        }
        [data-cp-theme="light"] .btn-cp-outline,
        [data-cp-theme="light"] .btn-spotify-outline {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #111827;
        }
        [data-cp-theme="light"] .btn-cp-outline:hover,
        [data-cp-theme="light"] .btn-spotify-outline:hover {
            background-color: #eef2f6;
            border-color: var(--cp-primary);
            color: var(--cp-primary);
        }
        .cp-live-feed-cta {
            transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }
        .cp-live-feed-cta:hover {
            background-color: var(--cp-primary);
            border-color: var(--cp-primary);
            color: #000000 !important;
        }
        [data-cp-theme="light"] .cp-live-feed-cta:hover {
            background-color: var(--cp-primary);
            border-color: var(--cp-primary);
            color: #000000 !important;
        }
        .cp-live-feed-cta:hover .material-symbols-outlined {
            color: #000000 !important;
        }
        [data-cp-theme="light"] .cp-badge-category {
            background-color: rgba(22, 163, 74, 0.1);
            border-color: rgba(22, 163, 74, 0.25);
            color: #166534 !important;
        }
        [data-cp-theme="light"] .cp-dash-main .btn-primary,
        [data-cp-theme="light"] .cp-dash-main .btn-success {
            color: #ffffff !important;
        }
        [data-cp-theme="light"] .dropdown-menu-dark {
            background-color: #ffffff !important;
            border-color: #dde2e7 !important;
            color: #111827 !important;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.1);
        }
        [data-cp-theme="light"] .dropdown-menu-dark .dropdown-item {
            color: #111827 !important;
        }
        [data-cp-theme="light"] .dropdown-menu-dark .dropdown-item:hover,
        [data-cp-theme="light"] .dropdown-menu-dark .dropdown-item:focus {
            background-color: #f1f5f9 !important;
        }
        [data-cp-theme="light"] .dropdown-menu-dark .dropdown-item.text-danger {
            color: #dc2626 !important;
        }
        [data-cp-theme="light"] .dropdown-menu-dark .dropdown-divider {
            border-color: #e2e8f0 !important;
        }
        .cp-sidebar-backdrop {
            display: none;
            position: fixed;
            inset: var(--topbar-height) 0 0 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: 1015;
        }
        .cp-sidebar-backdrop.show {
            display: block;
        }
        @media (min-width: 992px) {
            .cp-sidebar-backdrop {
                display: none !important;
            }
        }
        @media (max-width: 575.98px) {
            :root,
            [data-cp-theme="dark"],
            [data-cp-theme="light"] {
                --topbar-height: 68px;
            }
            .cp-dash-topbar {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
            .cp-dash-brand-group {
                gap: 0.5rem !important;
            }
            .cp-dash-brand {
                font-size: 1.125rem !important;
                gap: 0.35rem !important;
                white-space: nowrap;
            }
            .cp-dash-top-actions {
                gap: 0.25rem !important;
            }
            .cp-dash-language-switcher,
            .cp-dash-portal-link,
            .cp-dash-user-role {
                display: none !important;
            }
            .cp-dash-top-actions .btn {
                padding-left: 0.5rem !important;
                padding-right: 0.5rem !important;
            }
        }
        [data-cp-theme="light"] .cp-dash-main .table {
            --bs-table-bg: #ffffff !important;
            --bs-table-striped-bg: #f8fafc !important;
            --bs-table-hover-bg: #f1f5f9 !important;
            --bs-table-border-color: #e2e8f0 !important;
            color: #1f2937 !important;
        }
        [data-cp-theme="light"] .cp-dash-main .table thead th {
            background-color: #f1f5f9 !important;
            color: #475569 !important;
            border-bottom: 1px solid #cbd5e1 !important;
        }
        [data-cp-theme="light"] .cp-dash-main .table tbody td {
            border-bottom: 1px solid #e2e8f0 !important;
        }
        [data-cp-theme="light"] .cp-dash-main .form-control,
        [data-cp-theme="light"] .cp-dash-main .form-select {
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #111827;
        }
        [data-cp-theme="light"] .cp-dash-main .form-control:focus,
        [data-cp-theme="light"] .cp-dash-main .form-select:focus {
            background-color: #ffffff;
            color: #111827;
        }
        [data-cp-theme="light"] .cp-dash-main [style*="background-color: #202020"] {
            background-color: #f8fafc !important;
            border-color: #dde2e7 !important;
        }
    </style>
    @stack('styles')
</head>
<body>

    <!-- FIXED TOPBAR -->
    <header class="fixed-top cp-dash-topbar px-3 px-lg-4 d-flex align-items-center justify-content-between">
        <div class="cp-dash-brand-group d-flex align-items-center gap-3">
            <!-- Mobile Sidebar Toggle -->
            <button id="cpSidebarToggle" class="btn btn-cp-outline btn-sm d-lg-none p-1" type="button" aria-label="Toggle Menu Sidebar">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <!-- Brand Logo -->
            <a class="cp-dash-brand d-flex align-items-center gap-2 fw-bold fs-4 font-display text-white text-decoration-none" href="{{ route('dashboard.index') }}">
                <span class="d-inline-flex align-items-center justify-content-center rounded-2" style="width: 30px; height: 30px; background-color: var(--cp-primary); color: #000;">
                    <span class="material-symbols-outlined fs-5 fw-bold">terminal</span>
                </span>
                <span>Cyber<span class="cp-text-primary">Post</span></span>
            </a>
        </div>

        <!-- Right Actions -->
        <div class="cp-dash-top-actions d-flex align-items-center gap-2 gap-sm-3">
            <!-- Switcher Bahasa ID <-> EN -->
            <div class="cp-dash-language-switcher d-inline-flex align-items-center rounded-pill px-2 py-1 btn-cp-outline small">
                <span class="material-symbols-outlined cp-text-primary me-1 fs-6">translate</span>
                <a href="{{ route('locale.switch', 'id') }}"
                   class="text-decoration-none fw-bold px-1 {{ app()->getLocale() === 'id' ? 'cp-text-primary' : 'cp-text-muted' }}">ID</a>
                <span class="text-secondary mx-1">|</span>
                <a href="{{ route('locale.switch', 'en') }}"
                   class="text-decoration-none fw-bold px-1 {{ app()->getLocale() === 'en' ? 'cp-text-primary' : 'cp-text-muted' }}">EN</a>
            </div>

            <!-- Toggle Dark Mode & Light Mode -->
            <button type="button"
                    id="cpDashThemeToggle"
                    class="cp-dash-theme-toggle btn btn-sm btn-cp-outline rounded-pill px-3 d-inline-flex align-items-center gap-1"
                    title="{{ __('Ganti Tema Dark / Light Mode') }}"
                    aria-label="Toggle Dark or Light Mode">
                <span id="cpDashThemeIcon" class="material-symbols-outlined fs-6 cp-text-primary">light_mode</span>
                <span id="cpDashThemeLabel" class="d-none d-md-inline">Light Mode</span>
            </button>

            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="cp-dash-portal-link btn btn-sm btn-cp-outline rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6 cp-text-primary">language</span>
                <span>{{ __('Lihat Portal') }}</span>
            </a>

            <!-- User Profile Dropdown -->
            <div class="cp-dash-user-menu dropdown">
                <button class="btn btn-cp-outline rounded-pill py-1 ps-1 pe-3 d-flex align-items-center gap-2 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="rounded-circle badge-cp-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 30px; height: 30px; font-size: 0.75rem;">
                        {{ strtoupper(substr(auth()->user()->name ?? 'AK', 0, 2)) }}
                    </span>
                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name ?? 'Alya Kusuma' }}</span>
                    <span class="cp-dash-user-role badge badge-cp-primary rounded-pill text-uppercase" style="font-size: 0.65rem;">
                        {{ auth()->user()->role ?? 'ADMIN' }}
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary mt-2">
                    <li class="d-sm-none">
                        <div class="dropdown-item-text d-flex align-items-center gap-2" aria-label="{{ app()->getLocale() === 'en' ? 'Language' : 'Bahasa' }}">
                            <span class="material-symbols-outlined fs-6 cp-text-primary">translate</span>
                            <a class="small fw-bold text-decoration-none {{ app()->getLocale() === 'id' ? 'cp-text-primary' : 'cp-text-muted' }}"
                               href="{{ route('locale.switch', 'id') }}">ID</a>
                            <span class="text-secondary">|</span>
                            <a class="small fw-bold text-decoration-none {{ app()->getLocale() === 'en' ? 'cp-text-primary' : 'cp-text-muted' }}"
                               href="{{ route('locale.switch', 'en') }}">EN</a>
                        </div>
                    </li>
                    <li class="d-sm-none">
                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('home') }}" target="_blank" rel="noopener">
                            <span class="material-symbols-outlined fs-6 cp-text-primary">language</span> {{ __('Lihat Portal') }}
                        </a>
                    </li>
                    <li class="d-sm-none"><hr class="dropdown-divider border-secondary"></li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center gap-2" 
                           href="{{ Route::has('dashboard.profile.edit') ? route('dashboard.profile.edit') : (Route::has('profile.edit') ? route('profile.edit') : url('/dashboard/profile')) }}">
                            <span class="material-symbols-outlined fs-6 cp-text-primary">person</span> {{ __('Profil Saya') }}
                        </a>
                    </li>
                    <li><hr class="dropdown-divider border-secondary"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                <span class="material-symbols-outlined fs-6">logout</span> {{ __('Keluar') }}
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- SIDEBAR NAVIGATION -->
    <aside id="cpSidebar" class="cp-sidebar">
        <div class="cp-sidebar-label">{{ __('Redaksi') }}</div>
        
        <a href="{{ route('dashboard.index') }}" 
           class="cp-sidebar-link {{ request()->routeIs('dashboard.index') ? 'active' : '' }}">
            <span class="material-symbols-outlined">analytics</span>
            <span>{{ __('Analitik & Ringkasan') }}</span>
        </a>

        <a href="{{ Route::has('dashboard.articles.index') ? route('dashboard.articles.index') : url('/dashboard/articles') }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/articles*') || request()->is('dashboard/berita*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">article</span>
            <span>{{ __('Kelola Berita') }}</span>
        </a>

        <a href="{{ Route::has('dashboard.comments.index') ? route('dashboard.comments.index') : url('/dashboard/comments') }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/comments*') || request()->is('dashboard/komentar*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">forum</span>
            <span>{{ __('Komentar') }}</span>
            @if(($pendingCommentsCount ?? $totalComments ?? 0) > 0)
                <span class="badge badge-cp-subtle rounded-pill ms-auto">
                    {{ $pendingCommentsCount ?? $totalComments }}
                </span>
            @endif
        </a>

        @if(auth()->check() && auth()->user()->isAdmin())
            <div class="cp-sidebar-label">{{ __('Administrator') }}</div>
            
            <a href="{{ Route::has('dashboard.api-news.index') ? route('dashboard.api-news.index') : (Route::has('dashboard.news-import.index') ? route('dashboard.news-import.index') : (Route::has('tech-wire') ? route('tech-wire') : url('/dashboard/import'))) }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/import*') || request()->is('dashboard/news-import*') || request()->is('dashboard/api*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">cloud_sync</span>
                <span>{{ __('Impor API Berita') }}</span>
            </a>

            <a href="{{ Route::has('dashboard.categories.index') ? route('dashboard.categories.index') : url('/dashboard/categories') }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/categories*') || request()->is('dashboard/kategori*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">folder_open</span>
                <span>{{ __('Kategori') }}</span>
            </a>

            <a href="{{ Route::has('dashboard.tags.index') ? route('dashboard.tags.index') : url('/dashboard/tags') }}" 
               class="cp-sidebar-link {{ request()->is('dashboard/tags*') || request()->is('dashboard/tag*') ? 'active' : '' }}">
                <span class="material-symbols-outlined">sell</span>
                <span>{{ __('Tag Berita') }}</span>
            </a>
        @endif

        <div class="cp-sidebar-label">{{ __('Akun') }}</div>
        
        <a href="{{ Route::has('dashboard.profile.edit') ? route('dashboard.profile.edit') : (Route::has('profile.edit') ? route('profile.edit') : url('/dashboard/profile')) }}" 
           class="cp-sidebar-link {{ request()->is('dashboard/profile*') || request()->is('profile*') ? 'active' : '' }}">
            <span class="material-symbols-outlined">badge</span>
            <span>{{ __('Profil Saya') }}</span>
        </a>
    </aside>
    <div id="cpSidebarBackdrop" class="cp-sidebar-backdrop"></div>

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

            if (!isAnalyticsPage) {
                const pageHeading = mainArea.querySelector('h1');
                if (pageHeading && !pageHeading.querySelector('.cp-text-primary')) {
                    const text = pageHeading.textContent.trim();
                    const spaceIndex = text.indexOf(' ');
                    pageHeading.textContent = '';
                    const primarySpan = document.createElement('span');
                    primarySpan.className = 'cp-text-primary';
                    if (spaceIndex !== -1) {
                        primarySpan.textContent = text.substring(0, spaceIndex);
                        pageHeading.appendChild(primarySpan);
                        pageHeading.appendChild(document.createTextNode(text.substring(spaceIndex)));
                    } else if (text.length > 0) {
                        primarySpan.textContent = text;
                        pageHeading.appendChild(primarySpan);
                    }
                }
            }

            const outerButtons = mainArea.querySelectorAll('button[type="submit"], a.btn');
            outerButtons.forEach(function (btn) {
                if (btn.closest('table')) return;

                const isSecondaryOrDanger = btn.classList.contains('btn-danger') ||
                                            btn.classList.contains('btn-outline-danger') ||
                                            btn.classList.contains('btn-warning') ||
                                            btn.classList.contains('btn-outline-warning') ||
                                            btn.classList.contains('btn-secondary') ||
                                            btn.classList.contains('btn-outline-secondary') ||
                                            btn.classList.contains('btn-outline-light') ||
                                            btn.classList.contains('btn-link') ||
                                            btn.classList.contains('btn-close') ||
                                            btn.classList.contains('btn-cp-outline') ||
                                            btn.classList.contains('btn-spotify-outline') ||
                                            btn.classList.contains('btn-dark');

                if (!isSecondaryOrDanger) {
                    btn.classList.add('btn-cp-primary');
                }
            });

            const sidebar = document.getElementById('cpSidebar');
            const sidebarToggle = document.getElementById('cpSidebarToggle');
            const sidebarBackdrop = document.getElementById('cpSidebarBackdrop');
            function closeMobileSidebar() {
                sidebar?.classList.remove('show');
                sidebarBackdrop?.classList.remove('show');
            }
            sidebarToggle?.addEventListener('click', function () {
                const isOpen = sidebar?.classList.toggle('show');
                sidebarBackdrop?.classList.toggle('show', Boolean(isOpen));
            });
            sidebarBackdrop?.addEventListener('click', closeMobileSidebar);

            const tableCells = mainArea.querySelectorAll('table td');
            tableCells.forEach(function (td) {
                td.querySelectorAll('span, small, div, badge').forEach(function (el) {
                    if (el.children.length === 0 && el.textContent.trim().toLowerCase() === 'headline') {
                        el.className = 'cp-headline-pill';
                        el.innerHTML = '<span class="material-symbols-outlined" style="font-size: 13px;">star</span> Headline';
                    }
                });
            });

            const actionCells = mainArea.querySelectorAll('table td:last-child');
            actionCells.forEach(function (cell) {
                const buttons = cell.querySelectorAll('a, button');
                buttons.forEach(function (btn, index) {
                    btn.classList.add('btn');

                    const titleAttr = (btn.getAttribute('title') || btn.getAttribute('aria-label') || '').toLowerCase();
                    const rawText = btn.textContent.trim().toLowerCase();
                    const formMethod = btn.closest('form')?.querySelector('input[name="_method"]')?.value?.toUpperCase() || '';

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

    <script>
        window.cpApplyDashTheme = function (theme) {
            const validTheme = theme === 'light' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', validTheme);
            document.documentElement.setAttribute('data-cp-theme', validTheme);
            try {
                localStorage.setItem('cyberpost_theme', validTheme);
            } catch (e) {}

            const iconEl = document.getElementById('cpDashThemeIcon');
            const labelEl = document.getElementById('cpDashThemeLabel');
            if (iconEl) {
                iconEl.textContent = validTheme === 'dark' ? 'light_mode' : 'dark_mode';
            }
            if (labelEl) {
                labelEl.textContent = validTheme === 'dark' ? 'Light Mode' : 'Dark Mode';
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const initialTheme = document.documentElement.getAttribute('data-cp-theme') || 'dark';
            window.cpApplyDashTheme(initialTheme);

            const toggleBtn = document.getElementById('cpDashThemeToggle');
            toggleBtn?.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-cp-theme') || 'dark';
                window.cpApplyDashTheme(current === 'dark' ? 'light' : 'dark');
            });

            window.addEventListener('storage', function (e) {
                if (e.key === 'cyberpost_theme' && e.newValue) {
                    window.cpApplyDashTheme(e.newValue);
                }
            });
        });
    </script>

    @stack('scripts')
</body>
</html>