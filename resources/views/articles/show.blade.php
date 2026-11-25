@extends('layouts.app')

@section('title', $article->title . ' - CyberPost')

@section('content')
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
            <li class="breadcrumb-item">
                <a href="{{ route('categories.show', $article->category) }}">{{ $article->category->name }}</a>
            </li>
            <li class="breadcrumb-item active text-truncate text-secondary" style="max-width: 300px;" aria-current="page">
                {{ $article->title }}
            </li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="cp-card p-4 p-lg-5">
                @if (! $article->isPublished())
                    <div class="alert alert-warning small border-0">
                        <i class="bi bi-eye-slash me-1"></i>Pratinjau Draf: Berita ini belum dipublikasikan ke publik.
                    </div>
                @endif

                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <a href="{{ route('categories.show', $article->category) }}" class="badge rounded-pill cp-badge-category text-decoration-none px-3 py-2">
                        {{ $article->category->name }}
                    </a>
                    @if ($article->source_name)
                        <span class="badge rounded-pill bg-secondary bg-opacity-25 text-light px-3 py-2">
                            <i class="bi bi-broadcast me-1 text-success"></i>Sumber API: {{ $article->source_name }}
                        </span>
                    @endif
                </div>

                <h1 class="h2 font-editorial fw-bold text-white mb-3">{{ $article->title }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-3 text-secondary small pb-3 mb-4 border-bottom border-secondary-subtle">
                    <span><i class="bi bi-person-circle me-1 text-success"></i>{{ $article->author->name }}</span>
                    <span><i class="bi bi-calendar-event me-1"></i>{{ ($article->published_at ?? $article->created_at)->translatedFormat('d F Y, H:i') }} WIB</span>
                    <span><i class="bi bi-eye me-1"></i>{{ number_format($article->views) }} kali dibaca</span>
                    <span><i class="bi bi-chat-dots me-1"></i>{{ $article->approvedComments->count() }} komentar</span>
                </div>

                @if ($article->thumbnail_url)
                    <div class="mb-4 rounded-3 overflow-hidden">
                        <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="article-thumb-lg">
                    </div>
                @endif

                <p class="lead fw-semibold text-light opacity-75 mb-4">{{ $article->excerpt }}</p>

                <div class="article-content mb-4">
                    {!! nl2br(e($article->content)) !!}
                </div>

                @if ($article->source_url)
                    <div class="p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: #242424;">
                        <span class="small text-secondary">
                            <i class="bi bi-link-45deg me-1 text-success"></i>Artikel ini disinkronkan dari <strong>{{ $article->source_name }}</strong>.
                        </span>
                        <a href="{{ $article->source_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-spotify btn-sm px-3">
                            Baca Sumber Asli <i class="bi bi-box-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                @endif

                {{-- Tags --}}
                @if ($article->tags->isNotEmpty())
                    <div class="pt-3 border-top border-secondary-subtle d-flex flex-wrap align-items-center gap-2">
                        <span class="small fw-semibold text-secondary me-1"><i class="bi bi-hash me-1"></i>Topik:</span>
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="btn btn-sm btn-spotify-outline rounded-pill py-1 px-3">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </article>

            {{-- Author Bio Box --}}
            <div class="cp-card mt-4 p-4 d-flex align-items-start gap-3">
                <div class="cp-brand-mark flex-shrink-0" style="width: 48px; height: 48px;">
                    <i class="bi bi-pen-fill fs-5"></i>
                </div>
                <div>
                    <div class="small text-secondary">Ditulis / Dikurasi oleh</div>
                    <h6 class="fw-bold text-white mb-1">{{ $article->author->name }}</h6>
                    <p class="text-secondary small mb-0">
                        {{ $article->author->bio ?: 'Kontributor teknologi & keamanan siber di CyberPost.' }}
                    </p>
                </div>
            </div>

            {{-- Comments Section --}}
            <section id="komentar" class="cp-card mt-4 overflow-hidden">
                <div class="p-4 border-bottom border-secondary-subtle">
                    <h5 class="fw-bold text-white mb-0">
                        <i class="bi bi-chat-left-text me-2" style="color: var(--cp-green);"></i>Diskusi Pembaca ({{ $article->approvedComments->count() }})
                    </h5>
                </div>
                <div class="p-4">
                    <form action="{{ route('articles.comments.store', $article) }}" method="POST" class="mb-4 pb-4 border-bottom border-secondary-subtle">
                        @csrf
                        <h6 class="fw-semibold text-white mb-3">Tulis Komentar</h6>
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="author_name" class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                                <input type="text"
                                       id="author_name"
                                       name="author_name"
                                       value="{{ old('author_name', Auth::user()?->name) }}"
                                       class="form-control @error('author_name') is-invalid @enderror"
                                       placeholder="Masukkan nama Anda"
                                       required>
                                @error('author_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="author_email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                                <input type="email"
                                       id="author_email"
                                       name="author_email"
                                       value="{{ old('author_email', Auth::user()?->email) }}"
                                       class="form-control @error('author_email') is-invalid @enderror"
                                       placeholder="nama@email.com"
                                       required>
                                @error('author_email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="body" class="form-label small fw-semibold text-secondary">Komentar</label>
                            <textarea id="body"
                                      name="body"
                                      rows="3"
                                      class="form-control @error('body') is-invalid @enderror"
                                      placeholder="Bagikan pendapat teknis Anda..."
                                      required>{{ old('body') }}</textarea>
                            @error('body')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-spotify btn-sm px-4">
                            <i class="bi bi-send me-1"></i>Kirim Komentar
                        </button>
                    </form>

                    @forelse ($article->approvedComments as $comment)
                        <div class="d-flex gap-3 {{ !$loop->last ? 'mb-3 pb-3 border-bottom border-secondary-subtle' : '' }}">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 fw-bold"
                                 style="width: 40px; height: 40px; background-color: rgba(29, 185, 84, 0.2); color: var(--cp-green);">
                                {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-semibold small text-white">
                                        {{ $comment->author_name }}
                                        @if ($comment->user)
                                            <span class="badge rounded-pill cp-badge-category ms-1">Terdaftar</span>
                                        @endif
                                    </span>
                                    <span class="text-secondary" style="font-size: 0.78rem;">
                                        {{ $comment->created_at->diffForHumans() }}
                                    </span>
                                </div>
                                <p class="small mb-0 text-secondary">{{ $comment->body }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary small mb-0">Belum ada komentar. Jadilah yang pertama berdiskusi!</p>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- Sidebar --}}
        <aside class="col-lg-4">
            @if ($relatedArticles->isNotEmpty())
                <div class="cp-card mb-4 overflow-hidden">
                    <div class="p-3 fw-bold text-white border-bottom border-secondary-subtle">
                        <i class="bi bi-collection me-1" style="color: var(--cp-green);"></i>Berita Terkait
                    </div>
                    <div class="list-group list-group-flush">
                        @foreach ($relatedArticles as $related)
                            <a href="{{ route('articles.show', $related) }}" class="list-group-item list-group-item-action py-3">
                                <div class="fw-semibold small text-white mb-1">{{ $related->title }}</div>
                                <div class="text-secondary" style="font-size: 0.78rem;">
                                    {{ $related->published_at?->format('d M Y') }} &bull; {{ $related->author->name }}
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="cp-card overflow-hidden">
                <div class="p-3 fw-bold text-white border-bottom border-secondary-subtle">
                    <i class="bi bi-fire me-1" style="color: var(--cp-green);"></i>Terpopuler di CyberPost
                </div>
                <div class="list-group list-group-flush">
                    @foreach ($popularArticles as $index => $popular)
                        <a href="{{ route('articles.show', $popular) }}" class="list-group-item list-group-item-action py-3">
                            <div class="d-flex gap-3 align-items-start">
                                <span class="fw-bold" style="color: var(--cp-green);">{{ sprintf('%02d', $index + 1) }}</span>
                                <div>
                                    <div class="fw-semibold small text-white mb-1">{{ $popular->title }}</div>
                                    <div class="text-secondary" style="font-size: 0.78rem;">
                                        {{ number_format($popular->views) }} dibaca
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
@endsection
