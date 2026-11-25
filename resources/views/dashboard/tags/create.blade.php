@extends('layouts.dashboard')

@section('title', 'Tambah Tag')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 fw-bold text-white mb-0">Tambah Tag Baru</h1>
        <a href="{{ route('dashboard.tags.index') }}" class="btn btn-spotify-outline btn-sm px-3">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5">
            <div class="cp-card p-4">
                <form action="{{ route('dashboard.tags.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="name" class="form-label small fw-semibold text-secondary">Nama Tag <span class="text-danger">*</span></label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Misal: Penetration Testing"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-spotify px-4">
                        <i class="bi bi-save me-1"></i>Simpan Tag
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
