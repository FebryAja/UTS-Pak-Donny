@extends('layouts.dashboard')

@section('title', 'Edit Berita')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold text-white mb-0">Edit Berita</h1>
        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-spotify-outline btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="cp-card p-4">
        <form action="{{ route('dashboard.articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('dashboard.articles._form', ['submitLabel' => 'Perbarui Berita'])
        </form>
    </div>
@endsection
