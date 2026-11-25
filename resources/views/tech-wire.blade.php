@extends('layouts.app')

@section('title', 'Tech Wire API - CyberPost')

@section('content')
<div class="container">
    <div class="cp-card p-4 p-lg-5 mb-4">
        <span class="badge badge-cp-subtle rounded-pill px-3 py-2 mb-2 text-uppercase">
            ● Free Tech &amp; Cybersecurity API Feed
        </span>
        <h1 class="h2 fw-bold mb-2">Cyber<span class="cp-text-primary">Post</span> Tech Wire</h1>
        <p class="cp-text-muted mb-4 col-lg-8">
            Jelajahi berita teknologi dan keamanan siber langsung dari API gratis (<strong>DEV.to</strong> &amp; <strong>Hacker News</strong>) — tersedia mode <strong>Terbaru</strong> maupun <strong>Arsip / Berita Lama Populer</strong>.
        </p>

        <form action="{{ route('tech-wire') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small cp-text-muted fw-semibold">Sumber API Gratis</label>
                <select name="source" class="form-select cp-search-input">
                    <option value="devto" {{ $source === 'devto' ? 'selected' : '' }}>DEV.to Tech &amp; InfoSec</option>
                    <option value="hn" {{ $source === 'hn' ? 'selected' : '' }}>Hacker News Algolia</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small cp-text-muted fw-semibold">Topik Teknologi</label>
                <select name="topic" class="form-select cp-search-input">
                    @foreach ($topics as $key => $meta)
                        <option value="{{ $key }}" {{ $topic === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small cp-text-muted fw-semibold">Rentang Berita</label>
                <select name="timeframe" class="form-select cp-search-input">
                    <option value="latest" {{ $timeframe === 'latest' ? 'selected' : '' }}>Berita Terbaru</option>
                    <option value="archive" {{ $timeframe === 'archive' ? 'selected' : '' }}>Arsip &amp; Klasik (Lama)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-cp-primary w-100 rounded-pill py-2">
                    Muat Feed API
                </button>
            </div>
        </form>
    </div>

    @if ($apiError)
        <div class="alert alert-warning border-0 mb-4">
            {{ $apiError }}
        </div>
    @endif

    <div class="row g-3">
        @forelse ($items as $item)
            <div class="col-md-6 col-lg-4">
                <article class="cp-card cp-card-hover p-3 h-100 d-flex flex-column justify-content-between position-relative">
                    <div>
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 175px;">
                            @if (!empty($item['image']))
                                <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #1b3a28 0%, #242424 100%);">
                                    <span class="material-symbols-outlined cp-text-primary fs-1 mb-1">terminal</span>
                                    <span class="small cp-text-muted">{{ $item['source'] }}</span>
                                </div>
                            @endif
                            <span class="badge badge-cp-primary position-absolute top-0 start-0 m-2 rounded-pill">{{ $item['source'] }}</span>
                        </div>

                        <div class="small cp-text-muted mb-1">
                            {{ $item['published_date'] ?? \Carbon\Carbon::parse($item['published_at'])->format('d M Y') }}
                        </div>
                        <h2 class="h6 fw-bold text-white mb-2">
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-white stretched-link">
                                {{ $item['title'] }}
                            </a>
                        </h2>
                        <p class="cp-text-muted small mb-3">
                            {{ Str::limit($item['excerpt'], 125) }}
                        </p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25 small cp-text-muted">
                        <span>{{ $item['author'] }}</span>
                        <span class="cp-text-primary fw-bold">BUKA SUMBER ↗</span>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="cp-card p-5 text-center cp-text-muted">
                    Belum ada item feed API yang dimuat untuk filter ini.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection