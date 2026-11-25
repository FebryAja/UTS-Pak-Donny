@extends('layouts.app')

@section('title', isset($activeCategory) ? $activeCategory->name . ' - CyberPost' : (isset($activeTag) ? '#' . $activeTag->name . ' - CyberPost' : 'CyberPost - Berita Teknologi & Keamanan Siber'))

@section('content')
    {{-- Landing Hero Intro (Only on Main Home without active filters) --}}
    @if (!$activeCategory && !$activeTag && empty($filters['q']))
        <section class="cp-hero p-4 p-lg-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill cp-hero-badge px-3 py-2 mb-3">
                        <i class="bi bi-shield-check me-1"></i>TECH &amp; CYBERSECURITY NEWS HUB
                    </span>
                    <h1 class="display-6 fw-extrabold font-editorial text-white mb-3">
                        Selamat Datang di <span style="color: var(--cp-green);">CyberPost</span>
                    </h1>
                    <p class="lead text-secondary mb-4" style="max-width: 680px; font-size: 1.05rem;">
                        <strong>CyberPost</strong> adalah portal berita teknologi independen yang menyajikan analisis keamanan siber, kerentanan sistem, kecerdasan buatan, cloud DevSecOps, serta ringkasan berita teknologi global terbaru maupun arsip klasik melalui integrasi API gratis.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="#berita-terbaru" class="btn btn-spotify px-4 py-2">
                            <i class="bi bi-newspaper me-1"></i>Baca Berita Terbaru
                        </a>
                        <a href="{{ route('tech-wire') }}" class="btn btn-spotify-outline px-4 py-2">
                            <i class="bi bi-broadcast me-1"></i>Jelajahi Tech Wire API
                        </a>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="cp-card p-3 p-md-4 bg-black bg-opacity-50">
                        <div class="small text-uppercase fw-bold text-secondary mb-3" style="letter-spacing: 0.08em;">
                            Radar Topik CyberPost
                        </div>
                        <div class="d-flex flex-column gap-2 small">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary"><i class="bi bi-shield-exclamation me-2 text-success"></i>Cybersecurity &amp; Threat</span>
                                <span class="badge rounded-pill cp-badge-category">Aktif</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary"><i class="bi bi-bug me-2 text-success"></i>CVE &amp; AppSec</span>
                                <span class="badge rounded-pill cp-badge-category">Terverifikasi</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-secondary"><i class="bi bi-cpu me-2 text-success"></i>AI &amp; Cloud Security</span>
                                <span class="badge rounded-pill cp-badge-category">Live API</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Filter / Archive Banner --}}
    @if ($activeCategory || $activeTag || !empty($filters['q']))
        <div class="cp-card p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="small text-uppercase fw-bold" style="color: var(--cp-green);">Filter Berita Teknologi</span>
                <h2 class="h4 fw-bold text-white mb-1 mt-1">
                    @if ($activeCategory)
                        {{ $activeCategory->name }}
                    @elseif ($activeTag)
                        Topik #{{ $activeTag->name }}
                    @else
                        Hasil Pencarian: "{{ $filters['q'] }}"
                    @endif
                </h2>
                @if ($activeCategory && $activeCategory->description)
                    <p class="text-secondary mb-0 small">{{ $activeCategory->description }}</p>
                @endif
            </div>
            <a href="{{ route('home') }}" class="btn btn-spotify-outline btn-sm px-3">
                <i class="bi bi-arrow-counterclockwise me-1"></i>Kembali ke Beranda
            </a>
        </div>
    @endif

    {{-- Headline / Featured Article --}}
    @if ($featuredArticle)
        <section class="mb-5">
            <div class="cp-card cp-card-hover overflow-hidden">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-6">
                        @include('partials.thumbnail', ['article' => $featuredArticle, 'class' => 'w-100 h-100 object-fit-cover', 'style' => 'min-height: 310px;'])
                    </div>
                    <div class="col-lg-6 d-flex flex-column justify-content-center p-4 p-lg-5">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span class="badge rounded-pill" style="background-color: var(--cp-green); color: #000; font-weight: 700;">
                                SOROTAN UTAMA
                            </span>
                            <a href="{{ route('categories.show', $featuredArticle->category) }}" class="badge rounded-pill cp-badge-category text-decoration-none">
                                {{ $featuredArticle->category->name }}
                            </a>
                            <span class="text-secondary small">
                                {{ $featuredArticle->published_at?->diffForHumans() }}
                            </span>
                        </div>
                        <h2 class="h3 font-editorial fw-bold text-white mb-3">
                            <a href="{{ route('articles.show', $featuredArticle) }}" class="text-decoration-none text-white stretched-link">
                                {{ $featuredArticle->title }}
                            </a>
                        </h2>
                        <p class="text-secondary mb-4">{{ $featuredArticle->excerpt }}</p>
                        <div class="d-flex align-items-center justify-content-between text-secondary small mt-auto pt-3 border-top border-secondary-subtle">
                            <span><i class="bi bi-person-circle me-1"></i>{{ $featuredArticle->author->name }}</span>
                            <span><i class="bi bi-eye me-1"></i>{{ number_format($featuredArticle->views) }} dibaca</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="row g-4" id="berita-terbaru">
        {{-- Main News Grid --}}
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h5 fw-bold text-white mb-0">
                    <span class="me-2" style="color: var(--cp-green);">//</span>Berita Teknologi &amp; Siber
                </h2>
                <span class="text-secondary small">{{ $articles->total() }} artikel</span>
            </div>

            @if ($articles->isEmpty())
                <div class="cp-card p-5 text-center">
                    <i class="bi bi-journal-x fs-1 text-secondary d-block mb-2"></i>
                    <h6 class="fw-semibold text-white">Belum ada berita ditemukan</h6>
                    <p class="text-secondary small mb-3">Coba kata kunci teknologi lain atau reset filter.</p>
                    <a href="{{ route('home') }}" class="btn btn-spotify btn-sm px-4">Lihat Semua Berita</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($articles as $article)
                        <div class="col-md-6">
                            <article class="cp-card cp-card-hover h-100 overflow-hidden d-flex flex-column">
                                @include('partials.thumbnail', ['article' => $article, 'class' => 'article-thumb'])
                                <div class="p-3 p-md-4 d-flex flex-column flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <a href="{{ route('categories.show', $article->category) }}" class="badge rounded-pill cp-badge-category text-decoration-none">
                                            {{ $article->category->name }}
                                        </a>
                                        <span class="text-secondary small">
                                            {{ $article->published_at?->format('d M Y') }}
                                        </span>
                                    </div>

                                    <h3 class="h6 fw-bold font-editorial text-white mb-2">
                                        <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-white stretched-link">
                                            {{ $article->title }}
                                        </a>
                                    </h3>

                                    <p class="text-secondary small mb-3 flex-grow-1">
                                        {{ Str::limit($article->excerpt, 115) }}
                                    </p>

                                    <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary-subtle text-secondary small">
                                        <span>
                                            @if ($article->source_name)
                                                <i class="bi bi-broadcast me-1 text-success"></i>{{ $article->source_name }}
                                            @else
                                                <i class="bi bi-person me-1"></i>{{ $article->author->name }}
                                            @endif
                                        </span>
                                        <div class="d-flex gap-3">
                                            <span><i class="bi bi-eye me-1"></i>{{ $article->views }}</span>
                                            <span><i class="bi bi-chat me-1"></i>{{ $article->approved_comments_count }}</span>
                                        </div>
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

        {{-- Sidebar --}}
        <aside class="col-lg-4">
            {{-- Popular Articles --}}
            <div class="cp-card mb-4 overflow-hidden">
                <div class="p-3 fw-bold text-white border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                    <i class="bi bi-fire" style="color: var(--cp-green);"></i>Terpopuler di CyberPost
                </div>
                <div class="list-group list-group-flush">
                    @forelse ($popularArticles as $index => $popular)
                        <a href="{{ route('articles.show', $popular) }}" class="list-group-item list-group-item-action py-3">
                            <div class="d-flex gap-3 align-items-start">
                                <span class="fw-extrabold fs-5" style="color: var(--cp-green); min-width: 24px;">{{ sprintf('%02d', $index + 1) }}</span>
                                <div>
                                    <div class="fw-semibold small text-white mb-1">{{ $popular->title }}</div>
                                    <div class="text-secondary" style="font-size: 0.76rem;">
                                        {{ $popular->category->name }} &bull; {{ number_format($popular->views) }} dibaca
                                    </div>
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="p-3 text-secondary small">Belum ada berita terpopuler.</div>
                    @endforelse
                </div>
            </div>

            {{-- Categories Widget --}}
            <div class="cp-card mb-4 overflow-hidden">
                <div class="p-3 fw-bold text-white border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                    <i class="bi bi-folder2-open" style="color: var(--cp-green);"></i>Kategori Teknologi
                </div>
                <div class="list-group list-group-flush">
                    @foreach ($categories as $cat)
                        <a href="{{ route('categories.show', $cat) }}"
                           class="list-group-item list-group-item-action d-flex justify-content-between align-items-center {{ ($activeCategory?->id === $cat->id) ? 'active' : '' }}">
                            <span>{{ $cat->name }}</span>
                            <span class="badge rounded-pill {{ ($activeCategory?->id === $cat->id) ? 'bg-dark text-white' : 'bg-secondary bg-opacity-25 text-secondary' }}">
                                {{ $cat->articles_count }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Tags Widget --}}
            <div class="cp-card overflow-hidden">
                <div class="p-3 fw-bold text-white border-bottom border-secondary-subtle d-flex align-items-center gap-2">
                    <i class="bi bi-hash" style="color: var(--cp-green);"></i>Topik Keamanan &amp; Tech
                </div>
                <div class="p-3">
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}"
                               class="btn btn-sm rounded-pill {{ ($activeTag?->id === $tag->id) ? 'btn-spotify' : 'btn-spotify-outline' }}">
                                #{{ $tag->name }}
                                <span class="ms-1 opacity-75">({{ $tag->articles_count }})</span>
                            </a>
                        @empty
                            <span class="text-secondary small">Belum ada tag.</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </aside>
    </div>

    {{-- CyberPost Live Tech Wire Section (Free Tech API Feed: Latest & Archive) --}}
    @if (!empty($apiFeed['items']))
        <section id="api-feed" class="mt-5 pt-4 border-top border-secondary-subtle">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                <div>
                    <span class="badge rounded-pill cp-hero-badge px-3 py-1 mb-2">
                        <i class="bi bi-broadcast me-1"></i>LIVE TECH API FEED
                    </span>
                    <h2 class="h4 fw-bold text-white mb-1">CyberPost Tech Wire</h2>
                    <p class="text-secondary small mb-0">
                        Stream berita teknologi &amp; cybersecurity gratis dari API global (artikel terbaru maupun arsip lama).
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('home', ['wire_source' => 'devto', 'wire_time' => 'latest']) }}#api-feed"
                       class="btn btn-sm {{ request('wire_time', 'latest') === 'latest' && request('wire_source', 'devto') === 'devto' ? 'btn-spotify' : 'btn-spotify-outline' }}">
                        DEV.to Terbaru
                    </a>
                    <a href="{{ route('home', ['wire_source' => 'hn', 'wire_time' => 'archive']) }}#api-feed"
                       class="btn btn-sm {{ request('wire_source') === 'hn' ? 'btn-spotify' : 'btn-spotify-outline' }}">
                        Hacker News (Arsip &amp; Klasik)
                    </a>
                    <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-spotify-outline">
                        Semua Topik <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="row g-3">
                @foreach ($apiFeed['items'] as $wireItem)
                    <div class="col-md-6 col-xl-3">
                        <div class="cp-card cp-card-hover h-100 p-3 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge rounded-pill cp-badge-category">{{ $wireItem['source'] }}</span>
                                <span class="text-secondary" style="font-size: 0.74rem;">
                                    {{ $wireItem['published_date'] ?? \Carbon\Carbon::parse($wireItem['published_at'])->format('d M Y') }}
                                </span>
                            </div>
                            <h3 class="h6 fw-bold text-white mb-2">
                                <a href="{{ $wireItem['url'] }}" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-white stretched-link">
                                    {{ Str::limit($wireItem['title'], 75) }}
                                </a>
                            </h3>
                            <p class="text-secondary small mb-3 flex-grow-1">
                                {{ Str::limit($wireItem['excerpt'], 95) }}
                            </p>
                            <div class="small text-secondary d-flex justify-content-between align-items-center pt-2 border-top border-secondary-subtle">
                                <span><i class="bi bi-person me-1"></i>{{ Str::limit($wireItem['author'], 18) }}</span>
                                <span style="color: var(--cp-green);">Baca <i class="bi bi-box-arrow-up-right ms-1"></i></span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
