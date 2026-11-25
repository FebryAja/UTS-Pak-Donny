@extends('layouts.app')

@section('title', 'Daftar Penulis - CyberPost')

@section('content')
<div class="container">
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="cp-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge badge-cp-subtle rounded-pill px-3 py-2 mb-2 text-uppercase">Registrasi Kontributor</span>
                    <h1 class="h4 fw-bold text-white mb-1">Gabung Cyber<span class="cp-text-primary">Post</span></h1>
                    <p class="cp-text-muted small mb-0">Daftar sebagai penulis berita teknologi &amp; cybersecurity.</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold cp-text-muted">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control cp-search-input @error('name') is-invalid @enderror"
                               placeholder="Nama Anda"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold cp-text-muted">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control cp-search-input @error('email') is-invalid @enderror"
                               placeholder="nama@cyberpost.id"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold cp-text-muted">Kata Sandi</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control cp-search-input @error('password') is-invalid @enderror"
                               placeholder="Minimal 8 karakter"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold cp-text-muted">Konfirmasi Kata Sandi</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control cp-search-input"
                               placeholder="Ulangi kata sandi"
                               required>
                    </div>

                    <button type="submit" class="btn btn-cp-primary w-100 rounded-pill py-2">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 small cp-text-muted">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="cp-text-primary text-decoration-none fw-semibold">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection