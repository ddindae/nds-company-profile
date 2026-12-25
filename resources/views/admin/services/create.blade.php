@extends('layouts.admin')
@section('title', 'Tambah Layanan')
@section('page_title', 'Tambah Layanan Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4">
            <form action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Judul Layanan <span class="text-danger">*</span></label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="form-control @error('title') is-invalid @enderror"
                            placeholder="Contoh: Cloud DevOps Automation" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Class Bootstrap Icon <span class="text-danger">*</span></label>
                        <input type="text" name="icon" value="{{ old('icon', 'bi-code-slash') }}"
                            class="form-control @error('icon') is-invalid @enderror"
                            placeholder="bi-shield-check" required>
                        @error('icon') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Ringkasan Singkat (Excerpt) <span class="text-danger">*</span></label>
                        <input type="text" name="excerpt" value="{{ old('excerpt') }}"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            placeholder="Ringkasan 1 kalimat yang tampil di kartu halaman depan" required>
                        @error('excerpt') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold">Deskripsi Lengkap <span class="text-danger">*</span></label>
                        <textarea name="description" rows="4"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Penjelasan rinci mengenai ruang lingkup layanan..." required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="isActive" checked>
                            <label class="form-check-label small fw-semibold" for="isActive">
                                Tampilkan Layanan Ini Secara Aktif di Halaman Publik
                            </label>
                        </div>
                    </div>

                    <div class="col-12 d-flex justify-content-between pt-3 border-top mt-4">
                        <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">
                            <i class="bi bi-save me-1"></i> Simpan Layanan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection