@extends('layouts.app')

@section('title', 'Impor Multi-API Berita - Dashboard Redaksi')

@section('content')
<div class="container">
    <div class="cp-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-3">
            <div>
                <h1 class="h4 fw-bold mb-1">Kurasi &amp; Impor Multi-API Berita</h1>
                <p class="cp-text-muted small mb-0">
                    Pilih sumber API teknologi (DEV.to, Hacker News, Lobste.rs), tentukan kategori, lalu muat langsung ke artikel CyberPost.
                </p>
            </div>
            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3">
                Daftar Artikel CyberPost →
            </a>
        </div>

        <form method="GET" action="{{ route('dashboard.api-news.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Pilih Sumber API</label>
                <select name="source" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($sources as $key => $label)
                        <option value="{{ $key }}" {{ $selectedSource === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Topik</label>
                <select name="topic" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($topics as $key => $cfg)
                        <option value="{{ $key }}" {{ $selectedTopic === $key ? 'selected' : '' }}>{{ $cfg['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">Mode Waktu</label>
                <select name="timeframe" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    <option value="latest" {{ $selectedTimeframe === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="archive" {{ $selectedTimeframe === 'archive' ? 'selected' : '' }}>Populer / Arsip</option>
                </select>
            </div>
        </form>
    </div>

    @if (!empty($error))
        <div class="alert alert-warning bg-dark text-warning border-warning">{{ $error }}</div>
    @endif

    <div class="row g-4">
        @forelse ($items as $item)
            <div class="col-12 col-md-6 col-lg-4">
                <div class="cp-card h-100 d-flex flex-column p-3 p-md-4">
                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                        <span class="badge badge-cp-subtle rounded-pill">{{ $item['source'] }}</span>
                        <span class="cp-text-muted small">{{ $item['published_date'] ?? '' }}</span>
                    </div>

                    <h2 class="h6 fw-bold mb-2 text-white">{{ $item['title'] }}</h2>
                    <p class="cp-text-muted small flex-grow-1 mb-3">
                        {{ \Illuminate\Support\Str::limit($item['excerpt'] ?? '', 120) }}
                    </p>

                    @if (($item['source_key'] ?? '') === 'lobsters' && !empty($item['url']))
                        <div class="small mb-3">
                            <p class="cp-text-muted mb-1">API Lobste.rs hanya menyediakan judul dan ringkasan, bukan isi penuh.</p>
                            <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="cp-text-primary text-decoration-none">
                                Baca artikel lengkap di sumber asli →
                            </a>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dashboard.api-news.import') }}" class="mt-auto pt-3 border-top border-secondary border-opacity-25">
                        @csrf
                        <input type="hidden" name="title" value="{{ $item['title'] }}">
                        <input type="hidden" name="url" value="{{ $item['url'] }}">
                        <input type="hidden" name="excerpt" value="{{ $item['excerpt'] }}">
                        <input type="hidden" name="image" value="{{ $item['image'] }}">
                        <input type="hidden" name="source" value="{{ $item['source'] }}">
                        <input type="hidden" name="source_key" value="{{ $item['source_key'] }}">
                        <input type="hidden" name="external_id" value="{{ $item['external_id'] }}">
                        <input type="hidden" name="status" value="published">

                        <div class="mb-2">
                            <select name="category_id" class="form-select form-select-sm bg-dark text-white border-secondary" required>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-sm btn-cp-primary flex-grow-1 rounded-pill">
                                Impor ke CyberPost
                            </button>
                            <a href="{{ route('tech-wire.show', ['source' => $item['source_key'], 'id' => $item['external_id']]) }}"
                               class="btn btn-sm btn-cp-outline rounded-pill px-2" title="Pratinjau di CyberPost">
                                <span class="material-symbols-outlined fs-6 align-middle">visibility</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="cp-card p-4 text-center cp-text-muted">
                    Tidak ada item API yang ditemukan untuk filter saat ini.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection