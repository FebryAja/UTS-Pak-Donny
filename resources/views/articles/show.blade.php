@extends('layouts.app')

@section('title', $article->title . ' - CyberPost')

@section('content')
<div class="container">

    <!-- BREADCRUMB -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="cp-text-muted text-decoration-none">Beranda</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('categories.show', $article->category) }}" class="cp-text-muted text-decoration-none">
                    {{ $article->category->name }}
                </a>
            </li>
            <li class="breadcrumb-item active text-white text-truncate" style="max-width: min(320px, 55vw);" aria-current="page">
                {{ $article->title }}
            </li>
        </ol>
    </nav>

    @if (! $article->isPublished())
        <div class="alert alert-warning border-0 small mb-4">
            <span class="material-symbols-outlined align-middle fs-6 me-1">visibility_off</span>
            <strong>Pratinjau Draf:</strong> Berita ini belum dipublikasikan ke publik.
        </div>
    @endif

    <!-- HEADER ARTIKEL -->
    <div class="mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('categories.show', $article->category) }}" class="badge badge-cp-primary rounded-pill px-3 py-2 text-uppercase text-decoration-none">
                {{ $article->category->name }}
            </a>
            @if ($article->is_featured)
                <span class="badge badge-cp-subtle rounded-pill px-3 py-2">★ Sorotan Utama</span>
            @endif
            @if ($article->source_name)
                <span class="badge badge-cp-subtle rounded-pill px-3 py-2">● Sumber API: {{ $article->source_name }}</span>
            @endif
        </div>

        <h1 id="articleTitleText" class="display-6 fw-bold mb-3">{{ $article->title }}</h1>
        <p id="articleLeadExcerpt" class="lead cp-text-muted mb-4">{{ $article->excerpt }}</p>

        <!-- Author Bar -->
        <div class="cp-card p-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-circle badge-cp-primary d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px;">
                    {{ strtoupper(substr($article->author->name, 0, 2)) }}
                </div>
                <div>
                    <div class="fw-bold text-white">
                        {{ $article->author->name }}
                        <span class="badge bg-secondary ms-1 text-uppercase">{{ $article->author->role }}</span>
                    </div>
                    <div class="small cp-text-muted">
                        {{ ($article->published_at ?? $article->created_at)->translatedFormat('l, d F Y • H:i') }} WIB • {{ number_format($article->views) }} Pembaca
                    </div>
                </div>
            </div>
            <div class="d-flex gap-2">
                <a href="#komentar" class="btn btn-sm btn-cp-outline rounded-pill px-3 d-flex align-items-center gap-1">
                    <span class="material-symbols-outlined fs-6">chat_bubble</span> {{ $article->approvedComments->count() }} Komentar
                </a>
                @if ($article->safe_source_url)
                    <a href="{{ $article->safe_source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-cp-primary rounded-pill px-3 d-flex align-items-center gap-1">
                        <span class="material-symbols-outlined fs-6">open_in_new</span> Sumber Asli
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- GAMBAR UTAMA -->
    @if ($article->thumbnail_url)
        <div class="rounded-4 overflow-hidden mb-4 shadow" style="max-height: 480px;">
            <img src="{{ $article->thumbnail_url }}" class="w-100 object-fit-cover" alt="{{ $article->title }}">
        </div>
    @endif

    <!-- KONTEN ARTIKEL (8 Col) & SIDEBAR (4 Col) -->
    <div class="row g-4">
        <div class="col-lg-8">
            <!-- Toolbar Terjemahan Artikel Dua Arah (ID <-> EN) -->
            <div class="cp-card p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined cp-text-primary">translate</span>
                    <div>
                        <div class="small fw-bold text-white">Terjemahkan Artikel (ID ↔ EN)</div>
                        <div id="articleTranslateStatus" class="cp-text-muted" style="font-size: 0.74rem;">Menampilkan bahasa asli artikel</div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" id="btnArticleOriginal" class="btn btn-sm btn-cp-primary rounded-pill px-3">Asli</button>
                    <button type="button" id="btnArticleToId" class="btn btn-sm btn-cp-outline rounded-pill px-3">Indonesia (ID)</button>
                    <button type="button" id="btnArticleToEn" class="btn btn-sm btn-cp-outline rounded-pill px-3">English (EN)</button>
                </div>
            </div>

            <!-- Executive Brief Box -->
            <div class="cp-card p-4 mb-4 border-start border-4 border-success">
                <h5 class="fw-bold cp-text-primary mb-2">Ringkasan Eksekutif (Executive Brief)</h5>
                <p id="articleBriefExcerpt" class="mb-0 small text-white lh-base">{{ $article->excerpt }}</p>
            </div>

            <!-- Isi Artikel -->
            <article class="cp-card p-4 p-lg-5 fs-6 lh-lg cp-text-muted mb-4">
                <div id="articleBodyContent" class="cp-markdown-body">
                    {!! \Illuminate\Support\Str::markdown($article->content, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}
                </div>

                @if ($article->safe_source_url)
                    <div class="cp-card-inner p-3 mt-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span class="small cp-text-muted">
                            Artikel ini disinkronkan dari <strong class="text-white">{{ $article->source_name }}</strong>.
                        </span>
                        <a href="{{ $article->safe_source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-cp-primary rounded-pill px-3">
                            Baca di Sumber Asli ↗
                        </a>
                    </div>
                @endif

                {{-- Tags --}}
                @if ($article->tags->isNotEmpty())
                    <div class="pt-4 mt-4 border-top border-secondary border-opacity-25 d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-semibold cp-text-muted me-1">Topik Terkait:</span>
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="btn btn-sm btn-cp-outline rounded-pill py-1 px-3">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            <!-- Author Bio Box -->
            <div class="cp-card p-4 mb-4 d-flex align-items-start gap-3">
                <div class="rounded-circle badge-cp-primary d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 48px; height: 48px;">
                    {{ strtoupper(substr($article->author->name, 0, 2)) }}
                </div>
                <div>
                    <div class="small cp-text-muted">Ditulis / Dikurasi oleh</div>
                    <h6 class="fw-bold text-white mb-1">{{ $article->author->name }}</h6>
                    <p class="cp-text-muted small mb-0">
                        {{ $article->author->bio ?: 'Kontributor teknologi & keamanan siber di CyberPost Media Nusantara.' }}
                    </p>
                </div>
            </div>

            <!-- SECTION KOMENTAR (CRUD Komentar Laravel) -->
            <section class="cp-card p-4" id="komentar">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="h5 fw-bold mb-0">
                        Diskusi Pembaca <span class="badge badge-cp-subtle ms-2">{{ $article->approvedComments->count() }} Komentar</span>
                    </h4>
                </div>

                <!-- Form Tambah Komentar -->
                <form action="{{ route('articles.comments.store', $article) }}" method="POST" class="cp-card-inner p-3 p-lg-4 mb-4">
                    @csrf
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="author_name" class="form-label small fw-semibold">Nama Pembaca</label>
                            <input type="text"
                                   id="author_name"
                                   name="author_name"
                                   value="{{ old('author_name', Auth::user()?->name) }}"
                                   class="form-control cp-search-input form-control-sm @error('author_name') is-invalid @enderror"
                                   placeholder="Masukkan nama Anda..."
                                   required>
                            @error('author_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="author_email" class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email"
                                   id="author_email"
                                   name="author_email"
                                   value="{{ old('author_email', Auth::user()?->email) }}"
                                   class="form-control cp-search-input form-control-sm @error('author_email') is-invalid @enderror"
                                   placeholder="nama@email.com"
                                   required>
                            @error('author_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="body" class="form-label small fw-semibold">Tulis Tanggapan Anda</label>
                        <textarea id="body"
                                  name="body"
                                  rows="3"
                                  class="form-control cp-search-input form-control-sm @error('body') is-invalid @enderror"
                                  placeholder="Bagikan opini atau analisis teknis Anda..."
                                  required>{{ old('body') }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-sm btn-cp-primary rounded-pill px-4">Kirim Komentar</button>
                    </div>
                </form>

                <!-- Daftar Komentar -->
                <div class="d-flex flex-column gap-3">
                    @forelse ($article->approvedComments as $comment)
                        <div class="cp-card-inner p-3">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold text-white small">
                                    {{ $comment->author_name }}
                                    @if ($comment->user)
                                        <span class="badge badge-cp-subtle ms-1">Terverifikasi</span>
                                    @endif
                                </span>
                                <span class="cp-text-muted" style="font-size: 0.75rem;">
                                    {{ $comment->created_at->diffForHumans() }}
                                </span>
                            </div>
                            <p class="small cp-text-muted mb-0">{{ $comment->body }}</p>
                        </div>
                    @empty
                        <div class="cp-card-inner p-3 text-center small cp-text-muted">
                            Belum ada komentar. Jadilah yang pertama memberikan tanggapan!
                        </div>
                    @endforelse
                </div>
            </section>
        </div>

        <!-- Sidebar Detail Artikel -->
        <div class="col-lg-4 d-flex flex-column gap-4">
            <!-- API Meta Box -->
            <div class="cp-card p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-bold text-uppercase">Metadata &amp; Sumber</span>
                    <span class="badge badge-cp-subtle">ACTIVE 200 OK</span>
                </div>
                <div class="d-flex flex-column gap-2 small">
                    <div class="cp-card-inner p-2 px-3 d-flex justify-content-between">
                        <span class="cp-text-muted">Sumber Data</span>
                        <span class="text-white fw-semibold">{{ $article->source_name ?: 'Redaksi CyberPost' }}</span>
                    </div>
                    <div class="cp-card-inner p-2 px-3 d-flex justify-content-between">
                        <span class="cp-text-muted">Kategori</span>
                        <span class="cp-text-primary fw-semibold">{{ $article->category->name }}</span>
                    </div>
                    <div class="cp-card-inner p-2 px-3 d-flex justify-content-between">
                        <span class="cp-text-muted">Total Tayangan</span>
                        <span class="text-white fw-semibold">{{ number_format($article->views) }}x</span>
                    </div>
                </div>
            </div>

            <!-- Berita Terkait -->
            @if ($relatedArticles->isNotEmpty())
                <div class="cp-card p-3">
                    <h5 class="h6 fw-bold mb-3">Berita Terkait</h5>
                    <div class="d-flex flex-column gap-3">
                        @foreach ($relatedArticles as $related)
                            <div class="d-flex gap-3 align-items-center position-relative">
                                @if ($related->thumbnail_url)
                                    <img src="{{ $related->thumbnail_url }}" class="rounded-3 object-fit-cover flex-shrink-0" style="width: 70px; height: 70px;" alt="{{ $related->title }}">
                                @else
                                    <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 70px; height: 70px; background-color: var(--cp-surface-high);">
                                        <span class="material-symbols-outlined cp-text-primary">article</span>
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <span class="cp-text-primary" style="font-size: 0.7rem;">{{ $related->category->name }}</span>
                                    <h6 class="small fw-bold mb-1">
                                        <a href="{{ route('articles.show', $related) }}" class="text-white text-decoration-none stretched-link">
                                            {{ Str::limit($related->title, 60) }}
                                        </a>
                                    </h6>
                                    <span class="cp-text-muted" style="font-size: 0.7rem;">{{ $related->published_at?->format('d M Y') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Paling Banyak Dibaca -->
            <div class="cp-card p-3">
                <h5 class="h6 fw-bold mb-3 d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined cp-text-primary">local_fire_department</span> Terpopuler
                </h5>
                <div class="d-flex flex-column gap-2">
                    @foreach ($popularArticles as $idx => $popular)
                        <div class="cp-card-inner p-2 px-3 d-flex gap-3 align-items-start position-relative">
                            <span class="fw-bold cp-text-primary">#{{ $idx + 1 }}</span>
                            <div class="min-w-0">
                                <div class="small fw-bold text-white mb-1">
                                    <a href="{{ route('articles.show', $popular) }}" class="text-white text-decoration-none stretched-link">
                                        {{ Str::limit($popular->title, 58) }}
                                    </a>
                                </div>
                                <span class="cp-text-muted" style="font-size: 0.7rem;">{{ number_format($popular->views) }} pembaca</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleEl = document.getElementById('articleTitleText');
    const leadEl = document.getElementById('articleLeadExcerpt');
    const briefEl = document.getElementById('articleBriefExcerpt');
    const bodyEl = document.getElementById('articleBodyContent');
    const statusEl = document.getElementById('articleTranslateStatus');

    const btnOrig = document.getElementById('btnArticleOriginal');
    const btnId = document.getElementById('btnArticleToId');
    const btnEn = document.getElementById('btnArticleToEn');

    const originalData = {
        title: titleEl ? titleEl.textContent.trim() : '',
        excerpt: briefEl ? briefEl.textContent.trim() : '',
        contentHtml: bodyEl ? bodyEl.innerHTML : '',
        contentPlain: @json($article->content),
    };

    const cache = {};

    function setActiveButton(activeBtn) {
        [btnOrig, btnId, btnEn].forEach(b => {
            if (!b) return;
            b.classList.remove('btn-cp-primary');
            b.classList.add('btn-cp-outline');
        });
        if (activeBtn) {
            activeBtn.classList.remove('btn-cp-outline');
            activeBtn.classList.add('btn-cp-primary');
        }
    }

    function escapeHtml(str) {
        return str
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    async function translateArticle(targetLang, triggerBtn) {
        if (cache[targetLang]) {
            const cached = cache[targetLang];
            if (titleEl) titleEl.textContent = cached.title;
            if (leadEl) leadEl.textContent = cached.excerpt;
            if (briefEl) briefEl.textContent = cached.excerpt;
            if (bodyEl) bodyEl.innerHTML = escapeHtml(cached.content).replace(/\n/g, '<br>');
            statusEl.textContent = targetLang === 'id' ? 'Diterjemahkan ke Bahasa Indonesia (ID)' : 'Translated to English (EN)';
            setActiveButton(triggerBtn);
            return;
        }

        [btnOrig, btnId, btnEn].forEach(b => { if (b) b.disabled = true; });
        statusEl.textContent = targetLang === 'id' ? 'Menerjemahkan artikel ke Bahasa Indonesia...' : 'Translating article to English...';

        try {
            const res = await window.cpTranslateRequest({
                target_lang: targetLang,
                source_lang: targetLang === 'id' ? 'en' : 'id',
                fields: {
                    title: originalData.title,
                    excerpt: originalData.excerpt,
                    content: originalData.contentPlain
                }
            });

            if (res && res.fields) {
                cache[targetLang] = res.fields;
                if (titleEl) titleEl.textContent = res.fields.title;
                if (leadEl) leadEl.textContent = res.fields.excerpt;
                if (briefEl) briefEl.textContent = res.fields.excerpt;
                if (bodyEl) bodyEl.innerHTML = escapeHtml(res.fields.content).replace(/\n/g, '<br>');
                statusEl.textContent = targetLang === 'id' ? 'Diterjemahkan ke Bahasa Indonesia (ID)' : 'Translated to English (EN)';
                setActiveButton(triggerBtn);
            }
        } catch (err) {
            statusEl.textContent = 'Gagal menerjemahkan artikel. Coba lagi beberapa saat.';
        } finally {
            [btnOrig, btnId, btnEn].forEach(b => { if (b) b.disabled = false; });
        }
    }

    btnOrig?.addEventListener('click', () => {
        if (titleEl) titleEl.textContent = originalData.title;
        if (leadEl) leadEl.textContent = originalData.excerpt;
        if (briefEl) briefEl.textContent = originalData.excerpt;
        if (bodyEl) bodyEl.innerHTML = originalData.contentHtml;
        statusEl.textContent = 'Menampilkan bahasa asli artikel';
        setActiveButton(btnOrig);
    });

    btnId?.addEventListener('click', () => translateArticle('id', btnId));
    btnEn?.addEventListener('click', () => translateArticle('en', btnEn));
});
</script>
@endpush
@endsection
