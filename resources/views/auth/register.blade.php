@extends('layouts.app')

@section('title', 'Daftar Penulis - CyberPost')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="cp-card p-4 p-md-5 shadow-lg">
                <div class="text-center mb-4">
                    <span class="badge rounded-pill cp-hero-badge px-3 py-2 mb-2">REGISTRASI KONTRIBUTOR</span>
                    <h1 class="h4 fw-bold text-white mb-1">Gabung CyberPost</h1>
                    <p class="text-secondary small mb-0">Daftar sebagai penulis berita teknologi &amp; cybersecurity.</p>
                </div>

                <form action="{{ route('register.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nama Anda"
                               required
                               autofocus>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold text-secondary">Alamat Email</label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@cyberpost.id"
                               required>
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
                               placeholder="Minimal 8 karakter"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Konfirmasi Kata Sandi</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi kata sandi"
                               required>
                    </div>

                    <button type="submit" class="btn btn-spotify w-100 py-2">
                        <i class="bi bi-person-plus me-1"></i>Daftar Sekarang
                    </button>
                </form>

                <div class="text-center mt-4 small text-secondary">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
                </div>
            </div>
        </div>
    </div>
@endsection
