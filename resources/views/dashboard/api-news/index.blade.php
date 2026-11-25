@extends('layouts.dashboard')

@section('title', 'Impor Berita Teknologi API')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="badge rounded-pill cp-hero-badge px-3 py-1 mb-2">FREE TECH NEWS SYNC</span>
            <h1 class="h4 fw-bold text-white mb-1">Impor Berita Teknologi &amp; Cybersecurity dari API</h1>
            <p class="text-secondary small mb-0">
                Ambil berita teknologi terbaru maupun arsip lama dari API gratis (DEV.to &amp; Hacker News) lalu simpan ke database CyberPost.
            </p>
        </div>
    </div>

    <div class="cp-card p-4 mb-4">
        <form action="{{ route('dashboard.api-news.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label small text-secondary fw-semibold">Sumber API</label>
                <select name="source" class="form-select">
                    <option value="devto" {{ $source === 'devto' ? 'selected' : '' }}>DEV.to (Tech &amp; Security)</option>
                    <option value="hn" {{ $source === 'hn' ? 'selected' : '' }}>Hacker News (Algolia API)</option>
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
                <label class="form-label small text-secondary fw-semibold">Rentang Waktu</label>
                <select name="timeframe" class="form-select">
                    <option value="latest" {{ $timeframe === 'latest' ? 'selected' : '' }}>Berita Terbaru</option>
                    <option value="archive" {{ $timeframe === 'archive' ? 'selected' : '' }}>Arsip &amp; Populer (Berita Lama)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-spotify w-100">
                    <i class="bi bi-arrow-repeat me-1"></i>Ambil Data API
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
            @php
                $alreadyImported = $importedUrls->has($item['url']);
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="cp-card h-100 p-4 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge rounded-pill cp-badge-category">{{ $item['source'] }}</span>
                        <span class="text-secondary small">{{ $item['published_date'] ?? \Carbon\Carbon::parse($item['published_at'])->format('d M Y') }}</span>
                    </div>
                    <h2 class="h6 fw-bold text-white mb-2">{{ $item['title'] }}</h2>
                    <p class="text-secondary small mb-3 flex-grow-1">{{ Str::limit($item['excerpt'], 130) }}</p>

                    <div class="small text-secondary mb-3">
                        <i class="bi bi-person me-1"></i>{{ $item['author'] }} &bull;
                        <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                            Link Asli <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>

                    @if ($alreadyImported)
                        <button type="button" class="btn btn-secondary btn-sm w-100 rounded-pill" disabled>
                            <i class="bi bi-check2-all me-1"></i>Sudah Diimpor
                        </button>
                    @else
                        <form action="{{ route('dashboard.api-news.import') }}" method="POST" class="mt-auto pt-3 border-top border-secondary-subtle">
                            @csrf
                            <input type="hidden" name="title" value="{{ Str::limit($item['title'], 195, '') }}">
                            <input type="hidden" name="excerpt" value="{{ Str::limit($item['excerpt'], 490, '') }}">
                            <input type="hidden" name="source_url" value="{{ $item['url'] }}">
                            <input type="hidden" name="source_name" value="{{ $item['source'] }}">
                            <input type="hidden" name="source_key" value="{{ $item['source_key'] }}">
                            <input type="hidden" name="external_id" value="{{ $item['external_id'] }}">
                            <input type="hidden" name="image" value="{{ $item['image'] }}">
                            <input type="hidden" name="published_at" value="{{ is_string($item['published_at']) ? $item['published_at'] : $item['published_at']->toIso8601String() }}">
                            <input type="hidden" name="tags" value="{{ implode(',', $item['tags']) }}">

                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <select name="category_id" class="form-select form-select-sm" required>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-5">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="published">Published</option>
                                        <option value="draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-spotify btn-sm w-100">
                                <i class="bi bi-cloud-arrow-down me-1"></i>Impor ke Database
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="cp-card p-5 text-center text-secondary">
                    Tidak ada data dari API untuk filter yang dipilih.
                </div>
            </div>
        @endforelse
    </div>
@endsection
