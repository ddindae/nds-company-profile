@extends('layouts.admin')
@section('title', 'Profil & Ganti Password')
@section('page_title', 'Profil Administrator & Keamanan')

@section('content')
<div class="row g-4">
    <!-- Informasi Akun -->
    <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <div class="text-center mb-3">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary rounded-circle mb-2" style="width: 72px; height: 72px;">
                    <i class="bi bi-person-badge fs-1"></i>
                </div>
                <h5 class="fw-bold mb-0">{{ auth()->user()->name }}</h5>
                <small class="text-muted">{{ auth()->user()->email }}</small>
            </div>
            <hr>
            <div class="small text-muted">
                <div class="d-flex justify-content-between mb-2">
                    <span>Peran</span>
                    <span class="badge bg-primary-subtle text-primary">Administrator</span>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Terdaftar Sejak</span>
                    <span class="fw-semibold text-dark">{{ auth()->user()->created_at?->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Ganti Password -->
    <div class="col-md-7">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h6 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Kata Sandi</h6>

            <form action="{{ route('admin.profile.password') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Lama</label>
                    <input type="password" name="current_password"
                        class="form-control @error('current_password') is-invalid @enderror"
                        placeholder="Masukkan password saat ini" required>
                    @error('current_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold">Password Baru</label>
                    <input type="password" name="new_password"
                        class="form-control @error('new_password') is-invalid @enderror"
                        placeholder="Minimal 8 karakter" required>
                    @error('new_password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
                    <input type="password" name="new_password_confirmation"
                        class="form-control"
                        placeholder="Ulangi password baru" required>
                </div>

                <button type="submit" class="btn btn-primary rounded-3 px-4 fw-semibold">
                    <i class="bi bi-check-lg me-1"></i> Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection