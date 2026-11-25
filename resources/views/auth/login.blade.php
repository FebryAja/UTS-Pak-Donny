@extends('layouts.app')

@section('title', 'Masuk - CyberPost')

@section('content')
<div class="container">
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="cp-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge badge-cp-subtle rounded-pill px-3 py-2 mb-2 text-uppercase">CyberPost Console</span>
                    <h1 class="h4 fw-bold text-white mb-1">Masuk ke Dashboard</h1>
                    <p class="cp-text-muted small mb-0">Kelola berita teknologi, kategori, komentar, dan sinkronisasi API.</p>
                </div>

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold cp-text-muted">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control cp-search-input @error('email') is-invalid @enderror"
                               placeholder="admin@berita.test"
                               required
                               autofocus>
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
                               placeholder="Masukkan kata sandi"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small cp-text-muted" for="remember">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit" class="btn btn-cp-primary w-100 rounded-pill py-2">
                        Masuk ke Console
                    </button>
                </form>

                <div class="text-center mt-4 small cp-text-muted">
                    Belum punya akun penulis?
                    <a href="{{ route('register') }}" class="cp-text-primary text-decoration-none fw-semibold">Daftar di sini</a>
                </div>
            </div>

            <div class="cp-card mt-3 p-3 small">
                <div class="fw-bold text-white mb-2">Akun Demo CyberPost</div>
                <div class="cp-text-muted mb-1">
                    <strong class="text-white">Admin:</strong> <code>admin@berita.test</code> / <code>password</code>
                </div>
                <div class="cp-text-muted">
                    <strong class="text-white">Penulis:</strong> <code>penulis@berita.test</code> / <code>password</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection