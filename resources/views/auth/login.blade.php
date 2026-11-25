@extends('layouts.app')

@section('title', 'Masuk - CyberPost')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="cp-card p-4 p-md-5 shadow-lg">
                <div class="text-center mb-4">
                    <span class="badge rounded-pill cp-hero-badge px-3 py-2 mb-2">CYBERPOST CONSOLE</span>
                    <h1 class="h4 fw-bold text-white mb-1">Masuk ke Dashboard</h1>
                    <p class="text-secondary small mb-0">Kelola berita teknologi, kategori, dan sinkronisasi API.</p>
                </div>

                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="admin@berita.test"
                               required
                               autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan kata sandi"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label small text-secondary" for="remember">
                            Ingat saya di perangkat ini
                        </label>
                    </div>

                    <button type="submit" class="btn btn-spotify w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
                    </button>
                </form>

                <div class="text-center mt-4 small text-secondary">
                    Belum punya akun penulis?
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar di sini</a>
                </div>
            </div>

            <div class="cp-card mt-3 p-3 small">
                <div class="fw-bold text-white mb-2">
                    <i class="bi bi-info-circle me-1" style="color: var(--cp-green);"></i>Akun Demo CyberPost
                </div>
                <div class="text-secondary mb-1">
                    <strong class="text-white">Admin:</strong> <code>admin@berita.test</code> / <code>password</code>
                </div>
                <div class="text-secondary">
                    <strong class="text-white">Penulis:</strong> <code>penulis@berita.test</code> / <code>password</code>
                </div>
            </div>
        </div>
    </div>
@endsection
