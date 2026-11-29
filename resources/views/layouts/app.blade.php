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
    <title>@yield('title', app()->getLocale() === 'en' ? 'CyberPost - Technology News Portal' : 'CyberPost - Portal Berita Teknologi')</title>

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
            --cp-surface-hover: #2a2a2a;
            --cp-border: #282828;
            --cp-primary: #1DB954;
            --cp-primary-bright: #53e076;
            --cp-text-main: #ffffff;
            --cp-text-muted: #B3B3B3;
            --cp-header-bg: rgba(17, 17, 17, 0.98);
            --cp-header-scrolled: rgba(17, 17, 17, 0.82);
            --cp-topbar-bg: #161616;
            --cp-breaking-bg: #141414;
            --cp-footer-bg: #0e0e0e;
            --cp-input-bg: rgba(31, 31, 31, 0.9);
            --cp-nav-link: #d4d4d4;
        }

        [data-cp-theme="light"] {
            --cp-bg: #f4f6f8;
            --cp-surface: #ffffff;
            --cp-surface-high: #eef1f4;
            --cp-surface-hover: #e4e8ed;
            --cp-border: #dde2e7;
            --cp-primary: #16a34a;
            --cp-primary-bright: #15803d;
            --cp-text-main: #111827;
            --cp-text-muted: #4b5563;
            --cp-header-bg: rgba(255, 255, 255, 0.98);
            --cp-header-scrolled: rgba(255, 255, 255, 0.88);
            --cp-topbar-bg: #eef2f6;
            --cp-breaking-bg: #f8fafc;
            --cp-footer-bg: #ffffff;
            --cp-input-bg: #f1f5f9;
            --cp-nav-link: #374151;
        }

        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        body {
            background-color: var(--cp-bg);
            color: var(--cp-text-main);
            font-family: 'Inter', sans-serif;
            padding-top: 235px;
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

        /* Light Mode Overrides untuk komponen Bootstrap & utility dark */
        [data-cp-theme="light"] .text-white {
            color: #111827 !important;
        }
        [data-cp-theme="light"] .text-white-50 {
            color: #4b5563 !important;
        }
        [data-cp-theme="light"] .cp-header {
            background-color: var(--cp-header-bg);
            border-bottom: 1px solid var(--cp-border);
        }
        [data-cp-theme="light"] .cp-header.is-scrolled {
            background-color: var(--cp-header-scrolled);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
        }
        [data-cp-theme="light"] .cp-topbar {
            background-color: var(--cp-topbar-bg);
        }
        [data-cp-theme="light"] .cp-header.is-scrolled .cp-topbar {
            background-color: rgba(238, 242, 246, 0.85);
        }
        [data-cp-theme="light"] .cp-breaking-bar {
            background-color: var(--cp-breaking-bg);
        }
        [data-cp-theme="light"] .cp-header.is-scrolled .cp-breaking-bar {
            background-color: rgba(248, 250, 252, 0.85);
        }
        [data-cp-theme="light"] .cp-search-wrapper {
            background-color: var(--cp-input-bg);
            border-color: var(--cp-border);
        }
        [data-cp-theme="light"] .cp-search-wrapper:focus-within {
            background-color: #ffffff;
            border-color: var(--cp-primary);
        }
        [data-cp-theme="light"] .cp-search-wrapper input,
        [data-cp-theme="light"] .cp-search-wrapper input:focus {
            color: #111827;
        }
        [data-cp-theme="light"] .cp-user-pill {
            background-color: #f1f5f9;
            border-color: var(--cp-border);
            color: #111827;
        }
        [data-cp-theme="light"] .cp-user-pill:hover {
            background-color: #e2e8f0;
            color: #111827;
        }
        [data-cp-theme="light"] .cp-mobile-toggler {
            background-color: #f1f5f9;
            border-color: var(--cp-border);
            color: #111827;
        }
        [data-cp-theme="light"] .cp-cat-bar {
            border-top: 1px solid var(--cp-border);
            border-bottom: 1px solid var(--cp-border);
        }
        [data-cp-theme="light"] .nav-link-cp {
            color: var(--cp-nav-link);
        }
        [data-cp-theme="light"] .nav-link-cp:hover,
        [data-cp-theme="light"] .nav-link-cp.active {
            color: var(--cp-primary);
        }
        [data-cp-theme="light"] .cp-card {
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        [data-cp-theme="light"] .cp-card-hover:hover {
            background-color: #ffffff;
            border-color: #cbd5e1;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.08);
        }
        [data-cp-theme="light"] .btn-cp-outline {
            color: #111827;
            border-color: #cbd5e1;
        }
        [data-cp-theme="light"] .btn-cp-outline:hover {
            background-color: #eef2f6;
            color: var(--cp-primary);
            border-color: var(--cp-primary);
        }
        [data-cp-theme="light"] .btn-cp-primary {
            color: #000000;
        }
        [data-cp-theme="light"] .btn-cp-primary:hover {
            color: #000000;
        }
        [data-cp-theme="light"] .badge-cp-primary {
            color: #000000;
        }
        [data-cp-theme="light"] .cp-footer {
            background-color: var(--cp-footer-bg);
            border-top: 1px solid var(--cp-border);
        }
        [data-cp-theme="light"] .bg-dark {
            background-color: #f1f5f9 !important;
            color: #111827 !important;
        }
        [data-cp-theme="light"] .form-select.bg-dark,
        [data-cp-theme="light"] .form-control.bg-dark,
        [data-cp-theme="light"] .cp-search-input {
            background-color: #f8fafc !important;
            color: #111827 !important;
            border-color: #cbd5e1 !important;
        }
        [data-cp-theme="light"] #cpQuickTranslateModal .modal-content {
            background-color: #ffffff !important;
            border-color: #dde2e7 !important;
            color: #111827 !important;
        }
        [data-cp-theme="light"] #cpQuickTranslateModal .btn-close {
            filter: none !important;
        }
        [data-cp-theme="light"] .cp-lang-pill,
        [data-cp-theme="light"] .cp-theme-toggle-btn {
            background-color: #ffffff !important;
            border-color: #cbd5e1 !important;
            color: #111827 !important;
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
        [data-cp-theme="light"] .pagination .page-item.active .page-link {
            color: #ffffff;
        }

        .min-w-0 {
            min-width: 0;
        }

        img, video, iframe {
            max-width: 100%;
            height: auto;
        }

        @media (max-width: 991.98px) {
            body {
                padding-top: 165px;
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

        .cp-mobile-toggler {
            width: 40px;
            height: 40px;
            padding: 0;
            align-items: center;
            justify-content: center;
            background-color: var(--cp-surface-high);
            border: 1px solid #3a3a3a;
            border-radius: 0.65rem;
            color: #ffffff;
            transition: all 0.2s ease;
        }

        .cp-mobile-toggler:hover,
        .cp-mobile-toggler:focus {
            border-color: var(--cp-primary);
            color: var(--cp-primary);
            background-color: #2c2c2c;
        }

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

        .nav-link-cp:hover,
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

        .cp-live-feed-indicator {
            width: 7px;
            height: 7px;
            background-color: var(--cp-primary);
            transition: background-color 0.2s ease;
        }

        .btn-live-feed:hover .cp-live-feed-indicator {
            background-color: #000000;
        }

        .cp-breaking-bar {
            background-color: #141414;
            font-size: 0.8rem;
            padding-top: 0.65rem;
            padding-bottom: 0.65rem;
            transition: background-color 0.35s ease;
        }

        .cp-breaking-item:hover {
            color: var(--cp-primary) !important;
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

        .cp-footer {
            background-color: #0e0e0e;
            border-top: 1px solid var(--cp-border);
        }

        .pagination .page-link {
            background-color: var(--cp-surface);
            border-color: var(--cp-border);
            color: var(--cp-text-main);
        }

        .pagination .page-link:hover {
            background-color: var(--cp-surface-high);
            border-color: var(--cp-primary);
            color: var(--cp-primary);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--cp-primary);
            border-color: var(--cp-primary);
            color: #000000;
            font-weight: 700;
        }

        @media (max-width: 991.98px) {
            .cp-brand-row {
                padding-top: 0.8rem;
                padding-bottom: 0.8rem;
            }

            #mainNavbar {
                max-height: calc(100vh - 145px);
                overflow-y: auto;
                padding-bottom: 1rem;
            }

            #mainNavbar .nav-link-cp {
                display: block;
                margin-right: 0;
                padding: 0.75rem 0.25rem;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            }

            #mainNavbar .nav-link-cp.active::after {
                display: none;
            }
        }

        @media (max-width: 767.98px) {
            .display-4, .display-5 {
                font-size: 1.65rem !important;
                line-height: 1.28 !important;
            }

            .cp-card {
                border-radius: 0.65rem;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    @php
        $isEn = app()->getLocale() === 'en';
        $catEnMap = [
            'keamanan-siber' => 'Cybersecurity',
            'kerentanan-threat-intel' => 'Vulnerability & Threat Intel',
            'ai-machine-learning' => 'AI & Machine Learning',
            'cloud-devsecops' => 'Cloud & DevSecOps',
            'software-open-source' => 'Software & Open Source',
        ];
    @endphp

    <!-- FIXED HEADER & NAVBAR -->
    <header id="cpMainHeader" class="fixed-top cp-header">
        <!-- BARIS 1: TOP INFO BAR -->
        <div class="cp-topbar">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-1">
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <span>{{ now()->locale(app()->getLocale())->translatedFormat('l, d M Y') }}</span>
                    <span class="text-secondary d-none d-sm-inline">|</span>
                    <span class="d-none d-sm-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined cp-text-primary" style="font-size: 15px;">partly_cloudy_day</span>
                        Bandung 26°C {{ __('Cerah Berawan') }}
                    </span>
                    <span class="text-secondary d-none d-md-inline">|</span>
                    <span class="cp-text-primary fw-semibold d-none d-md-inline-flex align-items-center gap-1">
                        <span class="material-symbols-outlined" style="font-size: 15px;">trending_up</span>
                        USD/IDR Rp 16.240
                    </span>
                </div>
                <div class="d-flex align-items-center gap-2 gap-sm-3">
                    <!-- Toggle Dark Mode & Light Mode -->
                    <button type="button"
                            id="cpPortalThemeToggle"
                            class="btn btn-sm cp-theme-toggle-btn rounded-pill px-2 py-0 d-inline-flex align-items-center gap-1"
                            style="background-color: #202020; border: 1px solid #2e2e2e; color: #ffffff; font-size: 0.72rem;"
                            title="{{ __('Ganti Tema Dark / Light Mode') }}"
                            aria-label="Toggle Dark or Light Mode">
                        <span id="cpPortalThemeIcon" class="material-symbols-outlined cp-text-primary" style="font-size: 14px;">light_mode</span>
                        <span id="cpPortalThemeLabel" class="fw-semibold d-none d-sm-inline">Light</span>
                    </button>

                    <!-- Switcher Bahasa ID <-> EN -->
                    <div class="d-inline-flex align-items-center rounded-pill px-2 py-0 cp-lang-pill" style="background-color: #202020; border: 1px solid #2e2e2e;">
                        <span class="material-symbols-outlined cp-text-primary me-1" style="font-size: 14px;">translate</span>
                        <a href="{{ route('locale.switch', 'id') }}"
                           class="text-decoration-none fw-bold px-1 {{ app()->getLocale() === 'id' ? 'cp-text-primary' : 'cp-text-muted' }}"
                           title="Bahasa Indonesia">ID</a>
                        <span class="text-secondary mx-1">|</span>
                        <a href="{{ route('locale.switch', 'en') }}"
                           class="text-decoration-none fw-bold px-1 {{ app()->getLocale() === 'en' ? 'cp-text-primary' : 'cp-text-muted' }}"
                           title="English">EN</a>
                    </div>
                    <button type="button"
                            class="btn btn-link btn-sm p-0 cp-text-muted text-decoration-none d-inline-flex align-items-center gap-1"
                            data-bs-toggle="modal"
                            data-bs-target="#cpQuickTranslateModal"
                            title="{{ $isEn ? 'Open Quick Translator (ID ↔ EN)' : 'Buka Penerjemah Cepat (ID ↔ EN)' }}">
                        <span class="material-symbols-outlined cp-text-primary" style="font-size: 15px;">g_translate</span>
                        <span class="d-none d-md-inline">{{ $isEn ? 'Translator' : 'Penerjemah' }}</span>
                    </button>
                    <div class="d-none d-sm-flex align-items-center gap-2 text-secondary">
                        <a href="{{ route('tech-wire') }}" class="cp-text-muted text-decoration-none" title="Tech Wire"><span class="material-symbols-outlined" style="font-size: 16px;">podcasts</span></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- BARIS 2: BRAND LOGO, SEARCH BAR BESAR, & USER/AUTH ACTIONS -->
        <div class="cp-brand-row">
            <div class="container">
                <div class="d-flex align-items-center justify-content-between gap-2 gap-md-3">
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
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control p-1" placeholder="{{ __('Cari topik teknologi, kerentanan siber, atau nama tokoh...') }}">
                        </div>
                    </form>

                    <!-- Right Action Buttons -->
                    <div class="d-flex align-items-center gap-2 flex-shrink-0">
                        @auth
                            <div class="dropdown">
                                <button class="btn cp-user-pill rounded-pill py-1 ps-1 pe-2 pe-md-3 d-flex align-items-center gap-md-2 dropdown-toggle"
                                        type="button"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false"
                                        title="{{ auth()->user()->name }} - {{ __('Redaksi') }}">
                                    <span class="rounded-circle badge-cp-primary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 32px; height: 32px; font-size: 0.75rem;">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                                    </span>
                                    <span class="small fw-semibold d-none d-md-inline">{{ auth()->user()->name }} - {{ __('Redaksi') }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-secondary mt-2">
                                    <li>
                                        <a class="dropdown-item d-flex align-items-center gap-2" href="{{ route('dashboard.index') }}">
                                            <span class="material-symbols-outlined fs-6 cp-text-primary">dashboard</span> {{ __('Dashboard Redaksi') }}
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
                        @else
                            <a href="{{ route('login') }}"
                               title="{{ __('Masuk / Redaksi') }}"
                               aria-label="{{ __('Masuk / Redaksi') }}"
                               class="btn cp-user-pill rounded-pill py-2 px-2 ps-md-3 pe-md-4 d-flex align-items-center gap-md-2 small">
                                <span class="material-symbols-outlined fs-5 cp-text-primary">account_circle</span>
                                <span class="fw-semibold d-none d-md-inline">{{ __('Masuk / Redaksi') }}</span>
                            </a>
                        @endauth

                        <!-- Mobile Menu Toggler -->
                        <button class="btn cp-mobile-toggler d-inline-flex d-lg-none"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#mainNavbar"
                                aria-controls="mainNavbar"
                                aria-expanded="false"
                                aria-label="Toggle navigation">
                            <span class="material-symbols-outlined fs-4">menu</span>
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
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control p-1" placeholder="{{ __('Cari berita tech...') }}">
                        </div>
                    </form>

                    <!-- Menu Kategori -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-lg-wrap">
                        <li class="nav-item">
                            <a class="nav-link-cp {{ request()->routeIs('home') && !request('category') && !request('tag') ? 'active' : '' }}" href="{{ route('home') }}">
                                {{ __('BERANDA') }}
                            </a>
                        </li>
                        @foreach (($categories ?? collect())->take(6) as $navCategory)
                            <li class="nav-item">
                                <a class="nav-link-cp {{ request()->is('kategori/' . $navCategory->slug) ? 'active' : '' }}"
                                   href="{{ route('categories.show', $navCategory) }}">
                                    {{ strtoupper($isEn ? ($catEnMap[$navCategory->slug] ?? $navCategory->name) : $navCategory->name) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tombol LIVE API FEED di Kanan -->
                    <div class="py-2 py-lg-0 flex-shrink-0">
                        <a href="{{ route('tech-wire') }}" class="btn btn-live-feed rounded-pill px-3 py-1 d-inline-flex align-items-center gap-2">
                            <span class="rounded-circle d-inline-block cp-live-feed-indicator" aria-hidden="true"></span>
                            LIVE API FEED
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- BARIS 4: BREAKING NEWS TICKER (DINAMIS) -->
        <div class="cp-breaking-bar">
            <div class="container d-flex align-items-center justify-content-between gap-2 gap-md-3">
                <div class="d-flex align-items-center gap-2 gap-md-3 overflow-hidden flex-grow-1">
                    <span class="badge badge-cp-primary rounded-pill px-3 py-1 text-uppercase flex-shrink-0">
                        BREAKING
                    </span>
                    <div class="overflow-hidden flex-grow-1 small">
                        @if (isset($breakingArticles) && $breakingArticles->isNotEmpty())
                            @foreach ($breakingArticles as $index => $breaking)
                                <a href="{{ route('articles.show', $breaking) }}"
                                   class="cp-breaking-item text-white text-decoration-none text-truncate d-block {{ $index === 0 ? '' : 'd-none' }}">
                                    {{ $breaking->title }}
                                </a>
                            @endforeach
                        @else
                            <a href="{{ route('tech-wire') }}" class="text-white-50 text-decoration-none text-truncate d-block">
                                {{ $isEn ? 'Follow the latest technology & cybersecurity news in real-time on CyberPost' : 'Pantau berita teknologi & keamanan siber terbaru secara real-time di CyberPost' }}
                            </a>
                        @endif
                    </div>
                </div>
                <div class="d-flex align-items-center gap-1 text-secondary flex-shrink-0">
                    <button type="button" id="breakingPrev" class="btn btn-link btn-sm p-0 cp-text-muted text-decoration-none" title="{{ __('Sebelumnya') }}">
                        <span class="material-symbols-outlined fs-6">chevron_left</span>
                    </button>
                    <button type="button" id="breakingNext" class="btn btn-link btn-sm p-0 cp-text-muted text-decoration-none" title="{{ __('Selanjutnya') }}">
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
                        {{ $isEn
                            ? 'Independent technology & cybersecurity journalism portal. Delivering system vulnerability investigations, AI innovation curation, cloud ecosystems, and real-time API tech news feeds.'
                            : 'Portal jurnalisme teknologi & keamanan siber independen. Menyajikan investigasi kerentanan sistem, kurasi inovasi AI, ekosistem cloud, dan feed berita teknologi dari API secara real-time.' }}
                    </p>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-uppercase fw-bold small mb-3">{{ __('Kategori') }}</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 cp-text-muted">
                        @foreach (($categories ?? collect())->take(5) as $footerCat)
                            <li>
                                <a href="{{ route('categories.show', $footerCat) }}" class="text-decoration-none cp-text-muted">
                                    {{ $isEn ? ($catEnMap[$footerCat->slug] ?? $footerCat->name) : $footerCat->name }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-uppercase fw-bold small mb-3">{{ __('Navigasi') }}</h6>
                    <ul class="list-unstyled small d-flex flex-column gap-2 cp-text-muted">
                        <li><a href="{{ route('home') }}" class="text-decoration-none cp-text-muted">{{ __('Beranda') }}</a></li>
                        <li><a href="{{ route('tech-wire') }}" class="text-decoration-none cp-text-muted">{{ __('Tech Wire API') }}</a></li>
                        @guest
                            <li><a href="{{ route('login') }}" class="text-decoration-none cp-text-muted">{{ __('Login Redaksi') }}</a></li>
                            <li><a href="{{ route('register') }}" class="text-decoration-none cp-text-muted">{{ __('Daftar Penulis') }}</a></li>
                        @else
                            <li><a href="{{ route('dashboard.index') }}" class="text-decoration-none cp-text-muted">{{ __('Dashboard') }}</a></li>
                        @endguest
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-uppercase fw-bold small mb-2">CyberBrief™ Wire</h6>
                    <p class="cp-text-muted small mb-3">
                        {{ $isEn
                            ? 'Track global technology & cybersecurity news via DEV.to, Hacker News & Lobste.rs APIs.'
                            : 'Pantau berita teknologi & keamanan siber global melalui DEV.to, Hacker News & Lobste.rs API.' }}
                    </p>
                    <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-cp-primary rounded-pill px-4">
                        {{ __('Buka Live Tech Wire →') }}
                    </a>
                </div>
            </div>
            <div class="border-top border-secondary border-opacity-25 pt-3 d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small cp-text-muted text-center text-md-start">
                <span>&copy; {{ date('Y') }} CyberPost Media Nusantara.</span>
                <span>Powered by Multi-Tech API &amp; Laravel + Bootstrap 5</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Script Opacity Scroll, Auto Header Height & Breaking Ticker -->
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
            handleScroll();

            function syncHeaderPadding() {
                if (header) {
                    document.body.style.paddingTop = header.offsetHeight + 'px';
                }
            }
            syncHeaderPadding();
            window.addEventListener('resize', syncHeaderPadding);

            const breakingItems = document.querySelectorAll('.cp-breaking-item');
            const prevBtn = document.getElementById('breakingPrev');
            const nextBtn = document.getElementById('breakingNext');
            const breakingBar = document.querySelector('.cp-breaking-bar');

            if (breakingItems.length > 1) {
                let currentIndex = 0;
                let tickerTimer = null;

                function showBreaking(index) {
                    breakingItems[currentIndex].classList.add('d-none');
                    currentIndex = (index + breakingItems.length) % breakingItems.length;
                    breakingItems[currentIndex].classList.remove('d-none');
                }

                function startTicker() {
                    stopTicker();
                    tickerTimer = setInterval(() => showBreaking(currentIndex + 1), 4500);
                }

                function stopTicker() {
                    if (tickerTimer) clearInterval(tickerTimer);
                }

                prevBtn?.addEventListener('click', () => {
                    showBreaking(currentIndex - 1);
                    startTicker();
                });

                nextBtn?.addEventListener('click', () => {
                    showBreaking(currentIndex + 1);
                    startTicker();
                });

                breakingBar?.addEventListener('mouseenter', stopTicker);
                breakingBar?.addEventListener('mouseleave', startTicker);

                startTicker();
            }
        });
    </script>

    <!-- MODAL PENERJEMAH CEPAT DUA ARAH (ID <-> EN) -->
    <div class="modal fade" id="cpQuickTranslateModal" tabindex="-1" aria-labelledby="cpQuickTranslateModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content" style="background-color: #181818; border: 1px solid #2e2e2e; color: #fff;">
                <div class="modal-header border-secondary border-opacity-25">
                    <h5 class="modal-title fw-bold d-flex align-items-center gap-2" id="cpQuickTranslateModalLabel">
                        <span class="material-symbols-outlined cp-text-primary">translate</span>
                        <span>CyberPost Translator (<span class="cp-text-primary">ID ↔ EN</span>)</span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2 flex-grow-1">
                            <select id="cpModalSourceLang" class="form-select form-select-sm bg-dark text-white border-secondary" style="max-width: 180px;">
                                <option value="id" selected>Bahasa Indonesia (ID)</option>
                                <option value="en">English (EN)</option>
                            </select>
                            <button type="button" id="cpModalSwapLang" class="btn btn-sm btn-cp-outline rounded-pill px-2" title="{{ $isEn ? 'Swap Languages' : 'Tukar Arah Bahasa' }}">
                                <span class="material-symbols-outlined fs-6 align-middle">swap_horiz</span>
                            </button>
                            <select id="cpModalTargetLang" class="form-select form-select-sm bg-dark text-white border-secondary" style="max-width: 180px;">
                                <option value="en" selected>English (EN)</option>
                                <option value="id">Bahasa Indonesia (ID)</option>
                            </select>
                        </div>
                        <button type="button" id="cpModalRunTranslate" class="btn btn-sm btn-cp-primary rounded-pill px-4 d-inline-flex align-items-center gap-1">
                            <span class="material-symbols-outlined fs-6">translate</span>
                            <span>{{ $isEn ? 'Translate' : 'Terjemahkan' }}</span>
                        </button>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small cp-text-muted">{{ $isEn ? 'Source Text' : 'Teks Sumber' }}</label>
                            <textarea id="cpModalInputText" rows="6" class="form-control bg-dark text-white border-secondary" placeholder="{{ $isEn ? 'Type or paste Indonesian / English text here...' : 'Ketik atau tempel teks Bahasa Indonesia / Inggris di sini...' }}"></textarea>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small cp-text-muted mb-0">{{ $isEn ? 'Translation Result' : 'Hasil Terjemahan' }}</label>
                                <button type="button" id="cpModalCopyResult" class="btn btn-link btn-sm p-0 cp-text-primary text-decoration-none small">{{ $isEn ? 'Copy Result' : 'Salin Hasil' }}</button>
                            </div>
                            <textarea id="cpModalOutputText" rows="6" class="form-control bg-dark text-white border-secondary" readonly placeholder="{{ $isEn ? 'Translation result will appear here...' : 'Hasil terjemahan akan muncul di sini...' }}"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.cpApplyTheme = function (theme) {
            const validTheme = theme === 'light' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', validTheme);
            document.documentElement.setAttribute('data-cp-theme', validTheme);
            try {
                localStorage.setItem('cyberpost_theme', validTheme);
            } catch (e) {}

            const iconEl = document.getElementById('cpPortalThemeIcon');
            const labelEl = document.getElementById('cpPortalThemeLabel');
            if (iconEl) {
                iconEl.textContent = validTheme === 'dark' ? 'light_mode' : 'dark_mode';
            }
            if (labelEl) {
                labelEl.textContent = validTheme === 'dark' ? 'Light' : 'Dark';
            }
        };

        document.addEventListener('DOMContentLoaded', function () {
            const initialTheme = document.documentElement.getAttribute('data-cp-theme') || 'dark';
            window.cpApplyTheme(initialTheme);

            const themeToggleBtn = document.getElementById('cpPortalThemeToggle');
            themeToggleBtn?.addEventListener('click', function () {
                const current = document.documentElement.getAttribute('data-cp-theme') || 'dark';
                window.cpApplyTheme(current === 'dark' ? 'light' : 'dark');
            });

            window.addEventListener('storage', function (e) {
                if (e.key === 'cyberpost_theme' && e.newValue) {
                    window.cpApplyTheme(e.newValue);
                }
            });
        });

        window.cpTranslateRequest = async function (payload) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const response = await fetch('{{ route("translate.text") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(payload)
            });
            if (!response.ok) {
                throw new Error('Gagal memproses terjemahan.');
            }
            return await response.json();
        };

        document.addEventListener('DOMContentLoaded', function () {
            const srcSelect = document.getElementById('cpModalSourceLang');
            const tgtSelect = document.getElementById('cpModalTargetLang');
            const swapBtn = document.getElementById('cpModalSwapLang');
            const runBtn = document.getElementById('cpModalRunTranslate');
            const inputBox = document.getElementById('cpModalInputText');
            const outputBox = document.getElementById('cpModalOutputText');
            const copyBtn = document.getElementById('cpModalCopyResult');

            if (srcSelect && tgtSelect) {
                srcSelect.addEventListener('change', () => {
                    tgtSelect.value = srcSelect.value === 'id' ? 'en' : 'id';
                });
                tgtSelect.addEventListener('change', () => {
                    srcSelect.value = tgtSelect.value === 'id' ? 'en' : 'id';
                });
            }

            swapBtn?.addEventListener('click', () => {
                const prevSrc = srcSelect.value;
                srcSelect.value = tgtSelect.value;
                tgtSelect.value = prevSrc;
                if (outputBox.value.trim() !== '') {
                    const temp = inputBox.value;
                    inputBox.value = outputBox.value;
                    outputBox.value = temp;
                }
            });

            runBtn?.addEventListener('click', async () => {
                const text = inputBox.value.trim();
                if (!text) return;
                runBtn.disabled = true;
                outputBox.value = '{{ $isEn ? "Translating..." : "Sedang menerjemahkan..." }}';
                try {
                    const data = await window.cpTranslateRequest({
                        text: text,
                        source_lang: srcSelect.value,
                        target_lang: tgtSelect.value
                    });
                    outputBox.value = data.translated_text || '';
                } catch (e) {
                    outputBox.value = '{{ $isEn ? "An error occurred while translating text." : "Terjadi kesalahan saat menerjemahkan teks." }}';
                } finally {
                    runBtn.disabled = false;
                }
            });

            copyBtn?.addEventListener('click', () => {
                if (!outputBox.value) return;
                navigator.clipboard?.writeText(outputBox.value);
                const oldText = copyBtn.textContent;
                copyBtn.textContent = '{{ $isEn ? "Copied!" : "Tersalin!" }}';
                setTimeout(() => copyBtn.textContent = oldText, 1500);
            });
        });
    </script>

    @stack('scripts')
</body>
</html>