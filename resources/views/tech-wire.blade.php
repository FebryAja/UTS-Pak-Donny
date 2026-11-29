@extends('layouts.app')

@section('title', 'Live Tech Wire API - CyberPost')

@section('content')
@php
    $isEn = app()->getLocale() === 'en';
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
                <h1 class="h3 fw-bold mb-1">Cyber<span class="cp-text-primary">Post</span> Tech Wire</h1>
                <p class="cp-text-muted small mb-0">
                    {{ $isEn
                        ? 'Real-time technology & cybersecurity news from DEV.to, Hacker News, and Lobste.rs. Click an article to read directly on CyberPost.'
                        : 'Berita teknologi & keamanan siber real-time dari DEV.to, Hacker News, dan Lobste.rs. Klik berita untuk membaca langsung di CyberPost.' }}
                </p>
            </div>
        </div>

        <!-- Filter Sumber API & Topik -->
        <form method="GET" action="{{ route('tech-wire') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">{{ $isEn ? 'API Source' : 'Sumber API' }}</label>
                <select name="source" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($availableSources as $key => $label)
                        <option value="{{ $key }}" {{ $activeSource === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">{{ $isEn ? 'Technology Topic' : 'Topik Teknologi' }}</label>
                <select name="topic" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    @foreach ($availableTopics as $key => $cfg)
                        <option value="{{ $key }}" {{ $activeTopic === $key ? 'selected' : '' }}>{{ $cfg['label'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label small cp-text-muted mb-1">{{ $isEn ? 'Timeframe' : 'Rentang Waktu' }}</label>
                <select name="timeframe" class="form-select bg-dark text-white border-secondary" onchange="this.form.submit()">
                    <option value="latest" {{ $activeTimeframe === 'latest' ? 'selected' : '' }}>{{ $isEn ? 'Latest (Real-Time)' : 'Terbaru (Real-Time)' }}</option>
                    <option value="archive" {{ $activeTimeframe === 'archive' ? 'selected' : '' }}>{{ $isEn ? 'Popular / Archive' : 'Populer / Arsip' }}</option>
                </select>
            </div>
        </form>
    </div>

    <!-- Toolbar Terjemahkan Berita API (EN <-> ID) -->
    @if (!empty($feedItems))
        <div class="cp-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined cp-text-primary">translate</span>
                <div>
                    <div class="small fw-bold text-white">
                        {{ $isEn ? 'Translate API News (EN ↔ ID)' : 'Terjemahkan Berita API (EN ↔ ID)' }}
                    </div>
                    <div id="twGridTranslateStatus" class="cp-text-muted" style="font-size: 0.74rem;">
                        {{ $isEn ? 'Showing original source language' : 'Menampilkan bahasa sumber asli' }}
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="btnTwGridOrig" class="btn btn-sm btn-cp-primary rounded-pill px-3">
                    {{ $isEn ? 'Original' : 'Asli' }}
                </button>
                <button type="button" id="btnTwGridId" class="btn btn-sm btn-cp-outline rounded-pill px-3">Indonesia (ID)</button>
                <button type="button" id="btnTwGridEn" class="btn btn-sm btn-cp-outline rounded-pill px-3">English (EN)</button>
            </div>
        </div>
    @endif

    @php
        $feedError = $apiError ?? $error ?? null;
    @endphp
    @if (!empty($feedError))
        <div class="alert alert-warning border-0 shadow-sm mb-4">{{ $feedError }}</div>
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
                               class="text-white text-decoration-none tw-grid-title"
                               data-orig="{{ $item['title'] }}">
                                {{ $item['title'] }}
                            </a>
                        </h2>

                        <p class="cp-text-muted small flex-grow-1 mb-3 tw-grid-excerpt"
                           data-orig="{{ \Illuminate\Support\Str::limit($item['excerpt'] ?? '', 120) }}">
                            {{ \Illuminate\Support\Str::limit($item['excerpt'] ?? '', 120) }}
                        </p>

                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                            <a href="{{ route('tech-wire.show', ['source' => $item['source_key'], 'id' => $item['external_id']]) }}"
                               class="btn btn-sm btn-cp-primary rounded-pill px-3">
                                {{ $isEn ? 'Read on CyberPost' : 'Baca di CyberPost' }}
                            </a>
                            @if (!empty($item['url']))
                                <a href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="btn btn-sm btn-cp-outline rounded-pill px-2" title="{{ $isEn ? 'Open Original Source' : 'Buka Sumber Asli' }}">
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
                    {{ $isEn ? 'No technology news loaded for this filter.' : 'Belum ada berita teknologi yang dimuat untuk filter ini.' }}
                </div>
            </div>
        @endforelse
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnOrig = document.getElementById('btnTwGridOrig');
    const btnId = document.getElementById('btnTwGridId');
    const btnEn = document.getElementById('btnTwGridEn');
    const statusEl = document.getElementById('twGridTranslateStatus');
    const titles = document.querySelectorAll('.tw-grid-title');
    const excerpts = document.querySelectorAll('.tw-grid-excerpt');
    const cache = {};

    function setActive(activeBtn) {
        [btnOrig, btnId, btnEn].forEach(b => {
            if (!b) return;
            b.classList.remove('btn-cp-primary');
            b.classList.add('btn-cp-outline');
        });
        activeBtn?.classList.remove('btn-cp-outline');
        activeBtn?.classList.add('btn-cp-primary');
    }

    async function translateGrid(targetLang, triggerBtn) {
        if (!titles.length) return;
        if (cache[targetLang]) {
            titles.forEach((el, i) => el.textContent = cache[targetLang].titles[i]);
            excerpts.forEach((el, i) => el.textContent = cache[targetLang].excerpts[i]);
            statusEl.textContent = targetLang === 'id' ? 'Diterjemahkan ke Bahasa Indonesia (ID)' : 'Translated to English (EN)';
            setActive(triggerBtn);
            return;
        }

        [btnOrig, btnId, btnEn].forEach(b => { if (b) b.disabled = true; });
        statusEl.textContent = targetLang === 'id' ? 'Menerjemahkan berita API ke Bahasa Indonesia...' : 'Translating API news to English...';

        try {
            const fields = {};
            titles.forEach((el, i) => fields['t_' + i] = el.dataset.orig);
            excerpts.forEach((el, i) => fields['e_' + i] = el.dataset.orig);

            const res = await window.cpTranslateRequest({
                source_lang: targetLang === 'id' ? 'en' : 'id',
                target_lang: targetLang,
                fields: fields
            });

            if (res && res.fields) {
                cache[targetLang] = { titles: [], excerpts: [] };
                titles.forEach((el, i) => {
                    const val = res.fields['t_' + i] || el.dataset.orig;
                    el.textContent = val;
                    cache[targetLang].titles.push(val);
                });
                excerpts.forEach((el, i) => {
                    const val = res.fields['e_' + i] || el.dataset.orig;
                    el.textContent = val;
                    cache[targetLang].excerpts.push(val);
                });
                statusEl.textContent = targetLang === 'id' ? 'Diterjemahkan ke Bahasa Indonesia (ID)' : 'Translated to English (EN)';
                setActive(triggerBtn);
            }
        } catch (e) {
            statusEl.textContent = 'Gagal menerjemahkan berita API.';
        } finally {
            [btnOrig, btnId, btnEn].forEach(b => { if (b) b.disabled = false; });
        }
    }

    btnOrig?.addEventListener('click', () => {
        titles.forEach(el => el.textContent = el.dataset.orig);
        excerpts.forEach(el => el.textContent = el.dataset.orig);
        statusEl.textContent = @json($isEn ? 'Showing original source language' : 'Menampilkan bahasa sumber asli');
        setActive(btnOrig);
    });
    btnId?.addEventListener('click', () => translateGrid('id', btnId));
    btnEn?.addEventListener('click', () => translateGrid('en', btnEn));
});
</script>
@endpush
@endsection