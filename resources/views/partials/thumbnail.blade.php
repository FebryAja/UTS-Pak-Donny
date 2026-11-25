@php
    $class = $class ?? 'article-thumb';
    $style = $style ?? '';
@endphp

@if ($article->thumbnail_url)
    <img src="{{ $article->thumbnail_url }}" alt="{{ $article->title }}" class="{{ $class }}" @if ($style) style="{{ $style }}" @endif>
@else
    <div class="{{ $class }} article-thumb-placeholder" @if ($style) style="{{ $style }}" @endif>
        <i class="bi bi-shield-lock-fill fs-1 opacity-75 mb-2"></i>
        <span class="badge rounded-pill bg-black bg-opacity-50 text-white px-3 py-1">
            {{ $article->category->name ?? 'Cybersecurity' }}
        </span>
    </div>
@endif
