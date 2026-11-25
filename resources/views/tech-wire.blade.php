@extends('layouts.app')

@section('title', 'Tech Wire API - CyberPost')

@section('content')
    <div class="cp-hero p-4 p-md-5 mb-4">
        <span class="badge rounded-pill cp-hero-badge px-3 py-2 mb-2">
            <i class="bi bi-broadcast me-1"></i>FREE TECH &amp; CYBERSECURITY API
        </span>
        <h1 class="h2 fw-bold font-editorial text-white mb-2">CyberPost Tech Wire</h1>
        <p class="text-secondary mb-4" style="max-width: 720px;">
            Jelajahi berita teknologi dan keamanan siber langsung dari API gratis (<strong>DEV.to</strong> &amp; <strong>Hacker News</strong>) — tersedia mode <strong>Terbaru</strong> maupun <strong>Arsip / Berita Lama Populer</strong> khusus topik teknologi.
        </p>

        <form action="{{ route('tech-wire') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Sumber API Gratis</label>
                <select name="source" class="form-select">
                    <option value="devto" {{ $source === 'devto' ? 'selected' : '' }}>DEV.to Tech &amp; InfoSec</option>
                    <option value="hn" {{ $source === 'hn' ? 'selected' : '' }}>Hacker News Algolia</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Topik Teknologi</label>
                <select name="topic" class="form-select">
                    @foreach ($topics as $key => $meta)
                        <option value="{{ $key }}" {{ $topic === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Rentang Berita</label>
                <select name="timeframe" class="form-select">
                    <option value="latest" {{ $timeframe === 'latest' ? 'selected' : '' }}>Berita Terbaru</option>
                    <option value="archive" {{ $timeframe === 'archive' ? 'selected' : '' }}>Arsip &amp; Klasik (Lama)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-spotify w-100">
                    <i class="bi bi-funnel me-1"></i>Muat Feed API
                </button>
            </div>
        </form>
    </div>

    @if ($apiError)
        <div class="alert alert-warning border-0">
            <i class="bi bi-wifi-off me-2"></i>{{ $apiError }}
        </div>
    @endif

    <div class="row g-4">
        @forelse ($items as $item)
            <div class="col-md-6 col-lg-4">
                <article class="cp-card cp-card-hover h-100 overflow-hidden d-flex flex-column">
                    @if (!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="article-thumb">
                    @else
                        <div class="article-thumb article-thumb-placeholder">
                            <i class="bi bi-terminal fs-1 opacity-75 mb-2"></i>
                            <span class="badge rounded-pill bg-black bg-opacity-50">{{ $item['source'] }}</span>
                        </div>
                    @endif
                    <div class="p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge rounded-pill cp-badge-category">{{ $item['source'] }}</span>
                            <span class="text-secondary small">{{ $item['published_date'] ?? \Carbon\Carbon::parse($item['published_at'])->format('d M Y') }}</span>
                        </div>
                        <h2 class="h6 fw-bold text-white mb-2">
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-white stretched-link">
                                {{ $item['title'] }}
                            </a>
                        </h2>
                        <p class="text-secondary small mb-3 flex-grow-1">
                            {{ Str::limit($item['excerpt'], 125) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary-subtle small text-secondary">
                            <span><i class="bi bi-person me-1"></i>{{ $item['author'] }}</span>
                            <span style="color: var(--cp-green);">Buka Sumber <i class="bi bi-box-arrow-up-right ms-1"></i></span>
                        </div>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="cp-card p-5 text-center text-secondary">
                    Belum ada item feed API yang dimuat untuk filter ini.
                </div>
            </div>
        @endforelse
    </div>
@endsection
