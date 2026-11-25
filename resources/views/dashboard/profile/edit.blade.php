@extends('layouts.dashboard')

@section('title', 'Profil Saya')

@section('content')
    <div class="mb-4 text-center">
        <h1 class="h4 fw-bold text-white mb-1">Profil Pengguna</h1>
        <p class="text-secondary small mb-0">Perbarui identitas penulis dan kata sandi akun CyberPost Anda.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <div class="cp-card p-4">
                <form action="{{ route('dashboard.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-semibold text-secondary">Nama Lengkap</label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               class="form-control @error('name') is-invalid @enderror"
                               required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <input type="email" value="{{ $user->email }}" class="form-control opacity-75" disabled>
                    </div>

                    <div class="mb-3">
                        <label for="bio" class="form-label small fw-semibold text-secondary">Bio Singkat</label>
                        <textarea id="bio"
                                  name="bio"
                                  rows="3"
                                  class="form-control @error('bio') is-invalid @enderror"
                                  placeholder="Ceritakan profil singkat Anda...">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4 border-secondary-subtle">

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold text-secondary">Kata Sandi Baru (Opsional)</label>
                        <input type="password"
                               id="password"
                               name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Kosongkan jika tidak ingin mengubah kata sandi">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label small fw-semibold text-secondary">Konfirmasi Kata Sandi Baru</label>
                        <input type="password"
                               id="password_confirmation"
                               name="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi kata sandi baru">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-spotify px-4">
                            <span class="material-symbols-outlined fs-6 align-middle me-1" aria-hidden="true">save</span>
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
