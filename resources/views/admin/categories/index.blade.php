@extends('layouts.admin')
@section('title', 'Kelola Kategori')
@section('page_title', 'Manajemen Kategori Solusi')

@section('content')
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Kategori Portofolio</h6>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4">Nama Kategori</th>
                    <th>Slug</th>
                    <th class="text-center">Jumlah Proyek</th>
                    <th class="pe-4 text-end" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($categories as $cat)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $cat->name }}</td>
                        <td><code class="text-muted">/{{ $cat->slug }}</code></td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info">{{ $cat->portfolios_count }} Proyek</span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.categories.edit', $cat->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus kategori {{ $cat->name }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Belum ada data kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($categories->hasPages())
        <div class="card-footer bg-white px-4 py-3 border-top">
            {{ $categories->links() }}
        </div>
    @endif
</div>
@endsection