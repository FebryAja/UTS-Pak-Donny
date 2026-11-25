@extends('layouts.dashboard')

@section('title', 'Edit Komentar')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold text-white mb-0">Edit &amp; Moderasi Komentar</h1>
        <a href="{{ route('dashboard.comments.index') }}" class="btn btn-spotify-outline btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <div class="cp-card p-4">
                <p class="small text-secondary mb-3">
                    Artikel: <strong class="text-white">{{ $comment->article->title ?? '-' }}</strong>
                </p>

                <form action="{{ route('dashboard.comments.update', $comment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="author_name" class="form-label small fw-semibold text-secondary">Nama Pengirim</label>
                        <input type="text"
                               id="author_name"
                               name="author_name"
                               value="{{ old('author_name', $comment->author_name) }}"
                               class="form-control @error('author_name') is-invalid @enderror"
                               required>
                        @error('author_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="body" class="form-label small fw-semibold text-secondary">Isi Komentar</label>
                        <textarea id="body"
                                  name="body"
                                  rows="4"
                                  class="form-control @error('body') is-invalid @enderror"
                                  required>{{ old('body', $comment->body) }}</textarea>
                        @error('body')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="is_approved" class="form-label small fw-semibold text-secondary">Status Tampil</label>
                        <select id="is_approved" name="is_approved" class="form-select @error('is_approved') is-invalid @enderror">
                            <option value="1" {{ old('is_approved', $comment->is_approved ? '1' : '0') === '1' ? 'selected' : '' }}>Tampilkan di Portal</option>
                            <option value="0" {{ old('is_approved', $comment->is_approved ? '1' : '0') === '0' ? 'selected' : '' }}>Sembunyikan</option>
                        </select>
                        @error('is_approved')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-spotify px-4">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
