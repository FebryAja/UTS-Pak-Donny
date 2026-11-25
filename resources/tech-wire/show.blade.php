@extends('layouts.app')

@php
    $isEn = app()->getLocale() === 'en';
@endphp

@section('title', ($article['title'] ?? ($isEn ? 'Tech Wire Article' : 'Artikel Tech Wire')) . ' - CyberPost')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <a href="{{ route('tech-wire') }}" class="cp-text-muted text-decoration-none">Tech Wire</a>
        <span class="cp-text-muted mx-2">/</span>
        <span class="cp-text-muted">{{ $article['source'] ?? ($isEn ? 'Tech news' : 'Berita teknologi') }}</span>
    </nav>

    <article class="cp-card p-3 p-md-5">
        @if (!empty($article['image']))
            <img src="{{ $article['image'] }}" alt="{{ $article['title'] ?? 'Article image' }}"
                 class="w-100 rounded-3 mb-4" style="max-height: 420px; object-fit: cover;">
        @endif

        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="badge badge-cp-subtle rounded-pill">{{ $article['source'] ?? 'Tech Wire' }}</span>
            @if (!empty($article['author']))
                <span class="cp-text-muted small">{{ $article['author'] }}</span>
            @endif
            @if (!empty($article['published_date']))
                <span class="cp-text-muted small">{{ $article['published_date'] }}</span>
            @endif
        </div>

        <!-- Toolbar Terjemahan Tech Wire (EN <-> ID) -->
        <div class="cp-card-inner p-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="material-symbols-outlined cp-text-primary">translate</span>
                <div>
                    <div class="small fw-bold text-white">
                        {{ $isEn ? 'Translate API News (EN ↔ ID)' : 'Terjemahkan Berita API (EN ↔ ID)' }}
                    </div>
                    <div id="twTranslateStatus" class="cp-text-muted" style="font-size: 0.74rem;">
                        {{ $isEn ? 'Showing original source language' : 'Menampilkan bahasa sumber asli' }}
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="button" id="btnTwOriginal" class="btn btn-sm btn-cp-primary rounded-pill px-3">
                    {{ $isEn ? 'Original' : 'Asli' }}
                </button>
                <button type="button" id="btnTwToId" class="btn btn-sm btn-cp-outline rounded-pill px-3">Indonesia (ID)</button>
                <button type="button" id="btnTwToEn" class="btn btn-sm btn-cp-outline rounded-pill px-3">English (EN)</button>
            </div>
        </div>

        <h1 id="twTitleText" class="h2 fw-bold mb-3">{{ $article['title'] ?? ($isEn ? 'Tech news' : 'Berita teknologi') }}</h1>

        @if (!empty($article['excerpt']))
            <p id="twExcerptText" class="cp-text-muted fs-5 mb-4">{{ $article['excerpt'] }}</p>
        @endif

        @if (!empty($article['tags']))
            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach ($article['tags'] as $tag)
                    <span class="badge badge-cp-subtle rounded-pill">{{ $tag }}</span>
                @endforeach
            </div>
        @endif

        <hr class="border-secondary border-opacity-25">

        <div id="twBodyText" class="cp-text-muted lh-lg" style="white-space: pre-wrap;">
            @if (!empty($article['body_markdown']))
                {{ $article['body_markdown'] }}
            @elseif (!empty($article['body_html']))
                {{ strip_tags($article['body_html']) }}
            @else
                {{ $article['excerpt'] ?? ($isEn ? 'Article content is unavailable.' : 'Isi berita tidak tersedia.') }}
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('tech-wire') }}" class="btn btn-cp-outline rounded-pill px-4">
                {{ $isEn ? 'Back to Tech Wire' : 'Kembali ke Tech Wire' }}
            </a>
            @if (!empty($article['url']))
                <a href="{{ $article['url'] }}" target="_blank" rel="noopener noreferrer"
                   class="btn btn-cp-primary rounded-pill px-4">
                    {{ $isEn ? 'Open Original Source' : 'Buka Sumber Asli' }}
                </a>
            @endif
        </div>
    </article>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const titleEl = document.getElementById('twTitleText');
    const excerptEl = document.getElementById('twExcerptText');
    const bodyEl = document.getElementById('twBodyText');
    const statusEl = document.getElementById('twTranslateStatus');

    const btnOrig = document.getElementById('btnTwOriginal');
    const btnId = document.getElementById('btnTwToId');
    const btnEn = document.getElementById('btnTwToEn');

    const originalData = {
        title: titleEl ? titleEl.textContent.trim() : '',
        excerpt: excerptEl ? excerptEl.textContent.trim() : '',
        body: bodyEl ? bodyEl.textContent.trim() : ''
    };
    const cache = {};

    function setActive(btn) {
        [btnOrig, btnId, btnEn].forEach(b => {
            if (!b) return;
            b.classList.remove('btn-cp-primary');
            b.classList.add('btn-cp-outline');
        });
        btn?.classList.remove('btn-cp-outline');
        btn?.classList.add('btn-cp-primary');
    }

    async function runTwTranslate(targetLang, triggerBtn) {
        if (cache[targetLang]) {
            if (titleEl) titleEl.textContent = cache[targetLang].title;
            if (excerptEl) excerptEl.textContent = cache[targetLang].excerpt;
            if (bodyEl) bodyEl.textContent = cache[targetLang].body;
            statusEl.textContent = targetLang === 'id' ? 'Diterjemahkan ke Bahasa Indonesia (ID)' : 'Translated to English (EN)';
            setActive(triggerBtn);
            return;
        }
        [btnOrig, btnId, btnEn].forEach(b => { if (b) b.disabled = true; });
        statusEl.textContent = targetLang === 'id' ? 'Menerjemahkan ke Bahasa Indonesia...' : 'Translating to English...';
        try {
            const res = await window.cpTranslateRequest({
                target_lang: targetLang,
                source_lang: targetLang === 'id' ? 'en' : 'id',
                fields: originalData
            });
            if (res && res.fields) {
                cache[targetLang] = res.fields;
                if (titleEl) titleEl.textContent = res.fields.title;
                if (excerptEl) excerptEl.textContent = res.fields.excerpt;
                if (bodyEl) bodyEl.textContent = res.fields.body;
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
        if (titleEl) titleEl.textContent = originalData.title;
        if (excerptEl) excerptEl.textContent = originalData.excerpt;
        if (bodyEl) bodyEl.textContent = originalData.body;
        statusEl.textContent = '{{ $isEn ? "Showing original source language" : "Menampilkan bahasa sumber asli" }}';
        setActive(btnOrig);
    });
    btnId?.addEventListener('click', () => runTwTranslate('id', btnId));
    btnEn?.addEventListener('click', () => runTwTranslate('en', btnEn));
});
</script>
@endpush
@endsection