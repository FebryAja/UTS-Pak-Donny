@extends('layouts.dashboard')

@section('title', 'Tulis Berita Baru')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold text-white mb-0">Tulis Berita Baru</h1>
        <a href="{{ route('dashboard.articles.index') }}" class="btn btn-spotify-outline btn-sm px-3">
            <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">arrow_back</span>
            Kembali
        </a>
    </div>

    <div class="cp-card p-4">
        <form action="{{ route('dashboard.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('dashboard.articles._form', ['submitLabel' => 'Simpan Berita'])
        </form>
    </div>
@endsection
