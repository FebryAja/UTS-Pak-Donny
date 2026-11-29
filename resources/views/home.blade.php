@extends('layouts.app')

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

@section('title', isset($activeCategory)
    ? ($isEn ? ($catEnMap[$activeCategory->slug] ?? $activeCategory->name) : $activeCategory->name) . ' - CyberPost'
    : (isset($activeTag)
        ? '#' . $activeTag->name . ' - CyberPost'
        : ($isEn ? 'CyberPost - Latest Technology News Portal' : 'CyberPost - Portal Berita Teknologi Terkini')))

@section('content')
<div class="container">

    {{-- HERO BANNER INTRO (Hanya tampil di halaman utama tanpa filter) --}}
    @if (!$activeCategory && !$activeTag && empty($filters['q']))
        <div class="cp-card p-4 p-lg-5 mb-4 text-center">
            <span class="badge badge-cp-subtle rounded-pill px-3 py-2 mb-2 text-uppercase">
                ● {{ __('Portal Berita Teknologi & Keamanan Siber') }}
            </span>
            <h1 class="display-5 fw-bold mb-2">Cyber<span class="cp-text-primary">Post</span></h1>
            <p class="cp-text-muted fs-5 mb-0 col-lg-9 mx-auto">
                {{ $isEn
                    ? 'The latest technology news portal delivering in-depth coverage on AI, cybersecurity, system vulnerabilities, cloud DevSecOps, and global tech industry developments in real-time.'
                    : 'Portal berita teknologi terkini yang menyajikan liputan mendalam seputar AI, keamanan siber, kerentanan sistem, cloud DevSecOps, dan perkembangan industri teknologi global secara real-time.' }}
            </p>
        </div>
    @endif

    {{-- FILTER / ARCHIVE BANNER --}}
    @if ($activeCategory || $activeTag || !empty($filters['q']))
        <div class="cp-card p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge badge-cp-subtle rounded-pill px-3 py-1 mb-2 text-uppercase">
                    {{ $isEn ? 'News Filter' : 'Filter Berita' }}
                </span>
                <h1 class="h3 fw-bold text-white mb-1">
                    @if ($activeCategory)
                        {{ $isEn ? 'Category: ' . ($catEnMap[$activeCategory->slug] ?? $activeCategory->name) : 'Kategori: ' . $activeCategory->name }}
                    @elseif ($activeTag)
                        {{ $isEn ? 'Topic #' . $activeTag->name : 'Topik #' . $activeTag->name }}
                    @else
                        {{ $isEn ? 'Search Results: "' . $filters['q'] . '"' : 'Hasil Pencarian: "' . $filters['q'] . '"' }}
                    @endif
                </h1>
                @if ($activeCategory && $activeCategory->description)
                    <p class="cp-text-muted mb-0 small">{{ $activeCategory->description }}</p>
                @endif
            </div>
            <a href="{{ route('home') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3">
                {{ $isEn ? '← Back to Home' : '← Kembali ke Beranda' }}
            </a>
        </div>
    @endif

    {{-- HERO GRID: HEADLINE UTAMA (7 Col) & BERITA PILIHAN (5 Col) --}}
    @if ($featuredArticle)
        @php
            $sideHighlights = $popularArticles->where('id', '!=', $featuredArticle->id)->take(3);
        @endphp
        <div class="row g-4 mb-4">
            <!-- Main Headline -->
            <div class="{{ $sideHighlights->isNotEmpty() ? 'col-lg-7' : 'col-12' }}">
                <article class="cp-card cp-card-hover p-3 p-lg-4 h-100 d-flex flex-column justify-content-between position-relative">
                    <div>
                        <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 320px;">
                            @if ($featuredArticle->thumbnail_url)
                                <img src="{{ $featuredArticle->thumbnail_url }}" class="w-100 h-100 object-fit-cover" alt="{{ $featuredArticle->title }}">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #1b3a28 0%, #181818 100%);">
                                    <span class="material-symbols-outlined cp-text-primary mb-2" style="font-size: 3.5rem;">shield_lock</span>
                                    <span class="badge badge-cp-subtle rounded-pill px-3 py-1">
                                        {{ $isEn ? ($catEnMap[$featuredArticle->category->slug] ?? $featuredArticle->category->name) : $featuredArticle->category->name }}
                                    </span>
                                </div>
                            @endif
                            <div class="position-absolute top-0 start-0 m-3 d-flex gap-2">
                                <span class="badge badge-cp-primary rounded-pill px-3 py-2 text-uppercase">
                                    {{ $isEn ? ($catEnMap[$featuredArticle->category->slug] ?? $featuredArticle->category->name) : $featuredArticle->category->name }}
                                </span>
                                <span class="badge bg-dark bg-opacity-75 border border-secondary rounded-pill px-3 py-2">
                                    {{ $isEn ? 'Top Focus' : 'Fokus Utama' }}
                                </span>
                            </div>
                        </div>
                        <h2 class="h3 fw-bold mb-2">
                            <a href="{{ route('articles.show', $featuredArticle) }}" class="text-white text-decoration-none stretched-link">
                                {{ $featuredArticle->title }}
                            </a>
                        </h2>
                        <p class="cp-text-muted mb-3">
                            {{ $featuredArticle->excerpt }}
                        </p>
                    </div>

                    <div class="cp-card-inner p-2 px-3 d-flex flex-wrap justify-content-between align-items-center small cp-text-muted">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge rounded-circle badge-cp-primary p-2">
                                {{ strtoupper(substr($featuredArticle->author->name, 0, 2)) }}
                            </span>
                            <span class="text-white fw-semibold">{{ $featuredArticle->author->name }}</span>
                            <span>• {{ $featuredArticle->published_at?->locale(app()->getLocale())->diffForHumans() }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span><span class="material-symbols-outlined align-middle fs-6">visibility</span> {{ number_format($featuredArticle->views) }}</span>
                            <span><span class="material-symbols-outlined align-middle fs-6">chat_bubble</span> {{ $featuredArticle->approvedComments()->count() }}</span>
                        </div>
                    </div>
                </article>
            </div>

            <!-- Secondary Highlights -->
            @if ($sideHighlights->isNotEmpty())
                <div class="col-lg-5 d-flex flex-column gap-3">
                    @foreach ($sideHighlights as $highlight)
                        <article class="cp-card cp-card-hover p-3 flex-fill d-flex flex-column justify-content-between position-relative">
                            <div class="d-flex gap-3">
                                @if ($highlight->thumbnail_url)
                                    <img src="{{ $highlight->thumbnail_url }}" class="rounded-3 object-fit-cover flex-shrink-0" style="width: 110px; height: 85px;" alt="{{ $highlight->title }}">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 110px; height: 85px; background-color: var(--cp-surface-high);">
                                        <span class="material-symbols-outlined cp-text-primary fs-2">terminal</span>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="badge bg-secondary bg-opacity-25 cp-text-muted rounded-pill mb-1">
                                        {{ $isEn ? ($catEnMap[$highlight->category->slug] ?? $highlight->category->name) : $highlight->category->name }}
                                    </span>
                                    <h3 class="h6 fw-bold mb-0">
                                        <a href="{{ route('articles.show', $highlight) }}" class="text-white text-decoration-none stretched-link">
                                            {{ Str::limit($highlight->title, 75) }}
                                        </a>
                                    </h3>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between align-items-center small cp-text-muted mt-2 pt-2 border-top border-secondary border-opacity-25">
                                <span>{{ $highlight->published_at?->locale(app()->getLocale())->diffForHumans() }} • {{ number_format($highlight->views) }} {{ $isEn ? 'views' : 'dibaca' }}</span>
                                <span class="cp-text-primary fw-bold">{{ $isEn ? 'READ →' : 'BACA →' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- API STATUS BAR -->
    <div class="cp-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex flex-wrap align-items-center gap-3 small">
            <span class="badge bg-dark border border-secondary rounded-pill px-3 py-2">
                <span class="text-success">●</span> API Status: Live Connected
            </span>
            <span class="cp-text-muted">{{ $isEn ? 'Sources:' : 'Sumber:' }} <strong class="text-white">DEV.to, HackerNews, Lobste.rs &amp; Local DB</strong></span>
            <span class="cp-text-muted">{{ $isEn ? 'Total Articles:' : 'Total Artikel:' }} <strong class="text-white">{{ $articles->total() + ($featuredArticle ? 1 : 0) }} {{ $isEn ? 'Articles' : 'Artikel' }}</strong></span>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('home') }}" class="btn btn-sm {{ !$activeCategory && !$activeTag && empty($filters['q']) ? 'btn-cp-primary' : 'btn-cp-outline' }} rounded-pill px-3">{{ __('Semua') }}</a>
            <a href="{{ route('home', ['wire_source' => 'devto', 'wire_time' => 'latest']) }}#api-feed" class="btn btn-sm btn-cp-outline rounded-pill px-3">DEV.to API</a>
            <a href="{{ route('home', ['wire_source' => 'hn', 'wire_time' => 'archive']) }}#api-feed" class="btn btn-sm btn-cp-outline rounded-pill px-3">HackerNews API</a>
            <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3">Explorer API →</a>
        </div>
    </div>

    <!-- MAIN CONTENT (8 Col) & SIDEBAR (4 Col) -->
    <div class="row g-4" id="berita-terbaru">
        <!-- Left Column: Daftar Artikel Terbaru -->
        <div class="col-lg-8">
            <div class="cp-card p-3 mb-3 d-flex justify-content-between align-items-center">
                <h3 class="h5 fw-bold mb-0 border-start border-4 border-success ps-2">{{ __('Artikel Terbaru & Analisis') }}</h3>
                <span class="small cp-text-muted">{{ $articles->total() }} {{ $isEn ? 'articles available' : 'artikel tersedia' }}</span>
            </div>

            @if ($articles->isEmpty())
                <div class="cp-card p-5 text-center">
                    <span class="material-symbols-outlined fs-1 cp-text-muted d-block mb-2">article</span>
                    <h6 class="fw-bold text-white">{{ $isEn ? 'No articles found' : 'Belum ada berita ditemukan' }}</h6>
                    <p class="cp-text-muted small mb-3">{{ $isEn ? 'Try another technology keyword or reset your search filters.' : 'Coba kata kunci teknologi lain atau reset filter pencarian Anda.' }}</p>
                    <a href="{{ route('home') }}" class="btn btn-sm btn-cp-primary rounded-pill px-4">{{ $isEn ? 'View All News' : 'Lihat Semua Berita' }}</a>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($articles as $article)
                        <div class="col-md-6">
                            <article class="cp-card cp-card-hover p-3 h-100 d-flex flex-column justify-content-between position-relative">
                                <div class="min-w-0">
                                    <div class="position-relative rounded-3 overflow-hidden mb-3" style="height: 185px;">
                                        @if ($article->thumbnail_url)
                                            <img src="{{ $article->thumbnail_url }}" class="w-100 h-100 object-fit-cover" alt="{{ $article->title }}">
                                        @else
                                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="background: linear-gradient(135deg, #1b3a28 0%, #242424 100%);">
                                                <span class="material-symbols-outlined cp-text-primary fs-1 mb-1">security</span>
                                                <span class="small cp-text-muted">{{ $isEn ? ($catEnMap[$article->category->slug] ?? $article->category->name) : $article->category->name }}</span>
                                            </div>
                                        @endif
                                        <span class="badge badge-cp-primary position-absolute top-0 start-0 m-2 rounded-pill">
                                            {{ $isEn ? ($catEnMap[$article->category->slug] ?? $article->category->name) : $article->category->name }}
                                        </span>
                                        @if ($article->source_name)
                                            <span class="badge bg-dark bg-opacity-75 border border-secondary position-absolute top-0 end-0 m-2 rounded-pill">
                                                {{ $article->source_name }}
                                            </span>
                                        @endif
                                    </div>
                                    <h4 class="h6 fw-bold mb-2">
                                        <a href="{{ route('articles.show', $article) }}" class="text-white text-decoration-none stretched-link">
                                            {{ $article->title }}
                                        </a>
                                    </h4>
                                    <p class="small cp-text-muted">
                                        {{ Str::limit($article->excerpt, 115) }}
                                    </p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center small cp-text-muted pt-2 border-top border-secondary border-opacity-25">
                                    <span class="text-white fw-medium">
                                        {{ $article->source_name ?: $article->author->name }} • {{ $article->published_at?->format('d M Y') }}
                                    </span>
                                    <div class="d-flex align-items-center gap-2">
                                        <span><span class="material-symbols-outlined align-middle fs-6">visibility</span> {{ $article->views }}</span>
                                        <span><span class="material-symbols-outlined align-middle fs-6">chat_bubble</span> {{ $article->approved_comments_count }}</span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>

        <!-- Right Column: Sidebar -->
        <div class="col-lg-4 d-flex flex-column gap-4">
            <!-- Widget Terpopuler -->
            <div class="cp-card p-3 p-lg-4">
                <h4 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined cp-text-primary">local_fire_department</span> {{ __('Paling Banyak Dibaca') }}
                </h4>
                <div class="d-flex flex-column gap-3">
                    @forelse ($popularArticles as $index => $popular)
                        <div class="cp-card-inner p-2 px-3 d-flex gap-3 align-items-start position-relative">
                            <span class="fw-bold fs-5 {{ $index === 0 ? 'cp-text-primary' : 'cp-text-muted' }}">#{{ $index + 1 }}</span>
                            <div>
                                <h5 class="small fw-bold mb-1">
                                    <a href="{{ route('articles.show', $popular) }}" class="text-white text-decoration-none stretched-link">
                                        {{ $popular->title }}
                                    </a>
                                </h5>
                                <span class="cp-text-muted" style="font-size: 0.75rem;">
                                    {{ $isEn ? ($catEnMap[$popular->category->slug] ?? $popular->category->name) : $popular->category->name }} • {{ number_format($popular->views) }} {{ $isEn ? 'readers' : 'pembaca' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="small cp-text-muted mb-0">{{ $isEn ? 'No popular articles yet.' : 'Belum ada data artikel populer.' }}</p>
                    @endforelse
                </div>
            </div>

            <!-- Widget Kategori -->
            <div class="cp-card p-3 p-lg-4">
                <h4 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined cp-text-primary">folder_open</span> {{ __('Kategori Teknologi') }}
                </h4>
                <div class="d-flex flex-column gap-2">
                    @foreach ($categories as $cat)
                        <a href="{{ route('categories.show', $cat) }}"
                           class="cp-card-inner p-2 px-3 d-flex justify-content-between align-items-center text-decoration-none small {{ ($activeCategory?->id === $cat->id) ? 'border-success' : '' }}">
                            <span class="{{ ($activeCategory?->id === $cat->id) ? 'cp-text-primary fw-bold' : 'text-white' }}">
                                {{ $isEn ? ($catEnMap[$cat->slug] ?? $cat->name) : $cat->name }}
                            </span>
                            <span class="badge {{ ($activeCategory?->id === $cat->id) ? 'badge-cp-primary' : 'bg-secondary bg-opacity-25 cp-text-muted' }} rounded-pill">
                                {{ $cat->articles_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- Widget Tag / Topik -->
            <div class="cp-card p-3 p-lg-4">
                <span class="badge badge-cp-subtle mb-2">{{ __('Topik Populer') }}</span>
                <h4 class="h6 fw-bold mb-3">{{ __('Jelajahi Berdasarkan Tag') }}</h4>
                <div class="d-flex flex-wrap gap-2">
                    @forelse ($tags as $tag)
                        <a href="{{ route('tags.show', $tag) }}"
                           class="btn btn-sm rounded-pill {{ ($activeTag?->id === $tag->id) ? 'btn-cp-primary' : 'btn-cp-outline' }}">
                            #{{ $tag->name }} ({{ $tag->articles_count }})
                        </a>
                    @empty
                        <span class="small cp-text-muted">{{ $isEn ? 'No tags available yet.' : 'Belum ada tag tersedia.' }}</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- LIVE TECH WIRE API FEED SECTION --}}
    @if (!empty($apiFeed['items']))
        <section id="api-feed" class="mt-5 pt-4 border-top border-secondary border-opacity-25">
            <div class="cp-card p-3 p-lg-4 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge badge-cp-subtle rounded-pill px-3 py-1 mb-2">● LIVE TECH WIRE API</span>
                    <h2 class="h4 fw-bold text-white mb-1">
                        {{ $isEn ? 'Global Tech News Stream' : 'Stream Berita Teknologi Global' }}
                    </h2>
                    <p class="cp-text-muted small mb-0">
                        {{ $isEn
                            ? 'Real-time tech & cybersecurity news curation from DEV.to, Hacker News, and Lobste.rs.'
                            : 'Kurasi berita teknologi & cybersecurity gratis dari DEV.to, Hacker News, dan Lobste.rs secara real-time.' }}
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home', ['wire_source' => 'devto', 'wire_time' => 'latest']) }}#api-feed"
                       class="btn btn-sm {{ request('wire_source', 'devto') === 'devto' ? 'btn-cp-primary' : 'btn-cp-outline' }} rounded-pill px-3">
                        {{ $isEn ? 'DEV.to Latest' : 'DEV.to Terbaru' }}
                    </a>
                    <a href="{{ route('home', ['wire_source' => 'hn', 'wire_time' => 'archive']) }}#api-feed"
                       class="btn btn-sm {{ request('wire_source') === 'hn' ? 'btn-cp-primary' : 'btn-cp-outline' }} rounded-pill px-3">
                        {{ $isEn ? 'Hacker News Archive' : 'Hacker News Arsip' }}
                    </a>
                    <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3">
                        {{ $isEn ? 'All Topics →' : 'Semua Topik →' }}
                    </a>
                </div>
            </div>

            <!-- Toolbar Terjemahkan Berita API (EN <-> ID) -->
            <div class="cp-card p-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined cp-text-primary">translate</span>
                    <div>
                        <div class="small fw-bold text-white">
                            {{ $isEn ? 'Translate API News (EN ↔ ID)' : 'Terjemahkan Berita API (EN ↔ ID)' }}
                        </div>
                        <div id="homeApiTranslateStatus" class="cp-text-muted" style="font-size: 0.74rem;">
                            {{ $isEn ? 'Showing original source language' : 'Menampilkan bahasa sumber asli' }}
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="btnHomeApiOrig" class="btn btn-sm btn-cp-primary rounded-pill px-3">
                        {{ $isEn ? 'Original' : 'Asli' }}
                    </button>
                    <button type="button" id="btnHomeApiId" class="btn btn-sm btn-cp-outline rounded-pill px-3">Indonesia (ID)</button>
                    <button type="button" id="btnHomeApiEn" class="btn btn-sm btn-cp-outline rounded-pill px-3">English (EN)</button>
                </div>
            </div>

            <div class="row g-3" id="homeApiFeedGrid">
                @foreach ($apiFeed['items'] as $wireItem)
                    <div class="col-md-6 col-xl-3">
                        <div class="cp-card cp-card-hover p-3 h-100 d-flex flex-column justify-content-between position-relative">
                            <div>
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-cp-primary rounded-pill">{{ $wireItem['source'] }}</span>
                                    <span class="cp-text-muted" style="font-size: 0.74rem;">
                                        {{ $wireItem['published_date'] ?? \Carbon\Carbon::parse($wireItem['published_at'])->format('d M Y') }}
                                    </span>
                                </div>
                                <h3 class="h6 fw-bold text-white mb-2">
                                    <a href="{{ route('tech-wire.show', ['source' => $wireItem['source_key'], 'id' => $wireItem['external_id']]) }}"
                                       class="text-white text-decoration-none stretched-link home-api-title"
                                       data-orig="{{ Str::limit($wireItem['title'], 75) }}">
                                        {{ Str::limit($wireItem['title'], 75) }}
                                    </a>
                                </h3>
                                <p class="cp-text-muted small mb-3 home-api-excerpt"
                                   data-orig="{{ Str::limit($wireItem['excerpt'], 95) }}">
                                    {{ Str::limit($wireItem['excerpt'], 95) }}
                                </p>
                            </div>
                            <div class="small cp-text-muted d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                                <span>{{ Str::limit($wireItem['author'], 18) }}</span>
                                <span class="cp-text-primary fw-bold">{{ $isEn ? 'READ →' : 'BACA →' }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnOrig = document.getElementById('btnHomeApiOrig');
    const btnId = document.getElementById('btnHomeApiId');
    const btnEn = document.getElementById('btnHomeApiEn');
    const statusEl = document.getElementById('homeApiTranslateStatus');
    const titles = document.querySelectorAll('.home-api-title');
    const excerpts = document.querySelectorAll('.home-api-excerpt');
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

    async function translateCards(targetLang, triggerBtn) {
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
    btnId?.addEventListener('click', () => translateCards('id', btnId));
    btnEn?.addEventListener('click', () => translateCards('en', btnEn));
});
</script>
@endpush
@endsection