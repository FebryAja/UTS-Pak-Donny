@extends('layouts.dashboard')

@section('title', 'Detail Berita')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h4 fw-bold text-white mb-0">Detail Berita</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('articles.show', $article) }}" target="_blank" class="btn btn-spotify-outline btn-sm px-3">
                <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">open_in_new</span>
                Lihat di Portal
            </a>
            <a href="{{ route('dashboard.articles.edit', $article) }}" class="btn btn-spotify btn-sm px-3">
                <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">edit</span>
                Edit
            </a>
            <a href="{{ route('dashboard.articles.index') }}" class="btn btn-spotify-outline btn-sm px-3">
                <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">arrow_back</span>
                Kembali
            </a>
        </div>
    </div>

    <div class="cp-card p-4">
        <div class="mb-2 d-flex flex-wrap gap-2">
            <span class="badge rounded-pill cp-badge-category">{{ $article->category->name }}</span>
            <span class="badge rounded-pill {{ $article->status === 'published' ? 'bg-success bg-opacity-25 text-success' : 'bg-secondary bg-opacity-25 text-secondary' }}">
                {{ strtoupper($article->status) }}
            </span>
            @if ($article->is_featured)
                <span class="badge rounded-pill" style="background-color: var(--cp-green); color: #000;">HEADLINE</span>
            @endif
        </div>

        <h2 class="h3 fw-bold text-white mb-2">{{ $article->title }}</h2>
        <p class="text-secondary small mb-4">
            Penulis: <strong class="text-white">{{ $article->author->name }}</strong> &bull;
            Dibuat: {{ $article->created_at->format('d M Y H:i') }} &bull;
            Tayangan: {{ number_format($article->views) }}
        </p>

        @if ($article->thumbnail_url)
            <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="img-fluid rounded-3 mb-4" style="max-height: 360px;">
        @endif

        <p class="lead cp-text-muted">{{ $article->excerpt }}</p>
        <hr class="border-secondary-subtle">
        <div class="cp-markdown-body">{!! \Illuminate\Support\Str::markdown($article->content, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>

        @if ($article->tags->isNotEmpty())
            <div class="mt-4 pt-3 border-top border-secondary-subtle d-flex flex-wrap gap-2 align-items-center">
                <span class="small fw-semibold text-secondary me-1">Tag:</span>
                @foreach ($article->tags as $tag)
                    <span class="badge badge-cp-subtle rounded-pill">#{{ $tag->name }}</span>
                @endforeach
            </div>
        @endif
    </div>
@endsection
