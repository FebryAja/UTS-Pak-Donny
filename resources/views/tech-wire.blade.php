@extends('layouts.app')

@section('title', 'Live Tech Wire API - CyberPost')

@section('content')
@php
    $availableSources = \App\Services\TechNewsApiService::SOURCES;
    $availableTopics = \App\Services\TechNewsApiService::TOPICS;
    $activeSource = $source ?? request('source', 'all');
    $activeTopic = $topic ?? request('topic', 'cybersecurity');
    $activeTimeframe = $timeframe ?? request('timeframe', 'latest');
    $feedItems = $items ?? $articles ?? [];
@endphp

<div class="container">
    <div class="cp-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <span class="badge badge-cp-subtle rounded-pill px-3 py-1 mb-2">MULTI-API LIVE FEED</span>
                <h1 class="h3 fw-bold mb-1">CyberBrief™ Tech Wire</h1>
                <p class="cp-text-muted small mb-0">
                    Berita teknologi &amp; keamanan siber real-time dari DEV.to, Hacker News, dan Lobste.rs. Klik berita untuk membaca langsung di CyberPost.
                </p>
            </div>
        </div>

        <!-- Filter Sumber API & Topik -->
        <form method="GET" action="{{ route('tech-wire') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Sumber API</label>
                <select name="source" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($availableSources as $key => $label)
                        <option value="{{ $key }}" {{ $activeSource === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Topik Teknologi</label>
                <select name="topic" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($availableTopics as $key => $cfg)
                        <option value="{{ $key }}" {{ $activeTopic === $key ? 'selected' : '' }}>{{ $cfg['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Rentang Waktu</label>
                <select name="timeframe" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    <option value="latest" {{ $activeTimeframe === 'latest' ? 'selected' : '' }}>Terbaru (Real-Time)</option>
                    <option value="archive" {{ $activeTimeframe === 'archive' ? 'selected' : '' }}>Populer / Arsip</option>
                </select>
            </div>
        </form>
    </div>

    @if (!empty($error))
        <div class="alert alert-warning border-warning bg-dark text-warning">{{ $error }}</div>
    @endif

    <div class="row g-4">
        @forelse ($feedItems as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cp-card cp-card-hover h-100 d-flex flex-column overflow-hidden">
                    @if (!empty($item['image']))
                        <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}" class="w-100" style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                            <span class="badge badge-cp-subtle rounded-pill">{{ $item['source'] }}</span>
                            <span class="cp-text-muted small">{{ $item['published_date'] ?? '' }}</span>
                        </div>

                        <h2 class="h6 fw-bold mb-2">
                            <a href="{{ route('tech-wire.show', ['source' => $item['source_key'], 'id' => $item['external_id']]) }}"
                               class="text-white text-decoration-none">
                                {{ $item['title'] }}
                            </a>
                        </h2>

                        <p class="cp-text-muted small flex-grow-1 mb-3">
                            {{ \Illuminate\Support\Str::limit($item['excerpt'] ?? '', 120) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                            <a href="{{ route('tech-wire.show', ['source' => $item['source_key'], 'id' => $item['external_id']]) }}"
                               class="btn btn-sm btn-cp-primary rounded-pill px-3">
                                Baca di CyberPost
                            </a>
                            @if (!empty($item['url']))
                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="btn btn-sm btn-cp-outline rounded-pill px-2" title="Buka Sumber Asli">
                                    <span class="material-symbols-outlined fs-6 align-middle">open_in_new</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="cp-card p-4 text-center cp-text-muted">
                    Belum ada berita teknologi yang dimuat untuk filter ini.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection