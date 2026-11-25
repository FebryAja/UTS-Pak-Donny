@extends('layouts.app')

@section('title', $article['title'] . ' - CyberPost Tech Wire')

@push('styles')
<style>
    .cp-wire-content {
        line-height: 1.85;
        font-size: 1.02rem;
        color: #e2e8f0;
        word-break: break-word;
    }
    .cp-wire-content img {
        max-width: 100%;
        height: auto;
        border-radius: 0.75rem;
        margin: 1.25rem 0;
    }
    .cp-wire-content pre {
        background: #0d1117;
        border: 1px solid var(--cp-border);
        border-radius: 0.5rem;
        padding: 1rem;
        overflow-x: auto;
    }
    .cp-wire-content a {
        color: var(--cp-primary);
    }
</style>
@endpush

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <a href="{{ route('tech-wire') }}" class="btn btn-sm btn-cp-outline rounded-pill px-3 mb-4 d-inline-flex align-items-center gap-1">
                <span class="material-symbols-outlined fs-6">arrow_back</span>
                Kembali ke Live Tech Wire
            </a>

            <article class="cp-card p-3 p-md-5">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge badge-cp-subtle rounded-pill px-3 py-1">
                        {{ $article['source'] }}
                    </span>
                    <span class="cp-text-muted small">
                        Oleh <strong class="text-white">{{ $article['author'] }}</strong> • {{ $article['published_date'] }}
                    </span>
                </div>

                <h1 class="fw-bold mb-4">{{ $article['title'] }}</h1>

                @if (!empty($article['image']))
                    <img src="{{ $article['image'] }}"
                         alt="{{ $article['title'] }}"
                         class="img-fluid rounded-3 mb-4 w-100"
                         style="max-height: 420px; object-fit: cover;">
                @endif

                <div class="cp-wire-content mb-4">
                    {!! $article['body_html'] !!}
                </div>

                <div class="border-top border-secondary border-opacity-25 pt-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3">
                    <div class="d-flex flex-wrap gap-2">
                        @foreach (($article['tags'] ?? []) as $tag)
                            <span class="badge bg-dark border border-secondary text-light">#{{ $tag }}</span>
                        @endforeach
                    </div>

                    @if (!empty($article['url']) && $article['url'] !== '#')
                        <a href="{{ $article['url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-cp-primary rounded-pill px-4 d-inline-flex align-items-center gap-2">
                            Buka Sumber Asli
                            <span class="material-symbols-outlined fs-6">open_in_new</span>
                        </a>
                    @endif
                </div>
            </article>
        </div>
    </div>
</div>
@endsection