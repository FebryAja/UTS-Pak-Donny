@extends('layouts.app')

@section('title', ($article['title'] ?? 'Artikel Tech Wire') . ' - CyberPost')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-3">
        <a href="{{ route('tech-wire') }}" class="cp-text-muted text-decoration-none">Tech Wire</a>
        <span class="cp-text-muted mx-2">/</span>
        <span class="cp-text-muted">{{ $article['source'] ?? 'Berita teknologi' }}</span>
    </nav>

    <article class="cp-card p-3 p-md-5">
        @if (!empty($article['image']))
            <img src="{{ $article['image'] }}" alt="{{ $article['title'] ?? 'Gambar berita' }}"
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

        <h1 class="h2 fw-bold mb-3">{{ $article['title'] ?? 'Berita teknologi' }}</h1>

        @if (!empty($article['excerpt']))
            <p class="cp-text-muted fs-5 mb-4">{{ $article['excerpt'] }}</p>
        @endif

        @if (!empty($article['tags']))
            <div class="d-flex flex-wrap gap-2 mb-4">
                @foreach ($article['tags'] as $tag)
                    <span class="badge badge-cp-subtle rounded-pill">{{ $tag }}</span>
                @endforeach
            </div>
        @endif

        <hr class="border-secondary border-opacity-25">

        <div class="cp-text-muted lh-lg" style="white-space: pre-wrap;">
            @if (!empty($article['body_markdown']))
                {{ $article['body_markdown'] }}
            @elseif (!empty($article['body_html']))
                {{ strip_tags($article['body_html']) }}
            @else
                {{ $article['excerpt'] ?? 'Isi berita tidak tersedia.' }}
            @endif
        </div>

        <div class="d-flex flex-wrap gap-2 mt-4 pt-3 border-top border-secondary border-opacity-25">
            <a href="{{ route('tech-wire') }}" class="btn btn-cp-outline rounded-pill px-4">
                Kembali ke Tech Wire
            </a>
            @if (!empty($article['url']))
                <a href="{{ $article['url'] }}" target="_blank" rel="noopener noreferrer"
                   class="btn btn-cp-primary rounded-pill px-4">
                    Buka Sumber Asli
                </a>
            @endif
        </div>
    </article>
</div>
@endsection
