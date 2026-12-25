@extends('layouts.admin')
@section('title', 'Kelola Layanan')
@section('page_title', 'Manajemen Layanan (Services)')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Daftar Layanan Teknis</h6>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan Baru
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light small">
                <tr>
                    <th class="ps-4" width="60">Ikon</th>
                    <th>Nama Layanan & Slug</th>
                    <th>Ringkasan Singkat (Excerpt)</th>
                    <th class="text-center">Status</th>
                    <th class="pe-4 text-end" width="160">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse ($services as $srv)
                    <tr>
                        <td class="ps-4">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                <i class="bi {{ $srv->icon }} fs-5"></i>
                            </div>
                        </td>
                        <td>
                            <strong>{{ $srv->title }}</strong><br>
                            <code class="text-muted" style="font-size: 0.75rem;">/{{ $srv->slug }}</code>
                        </td>
                        <td class="text-muted">{{ \Illuminate\Support\Str::limit($srv->excerpt, 65) }}</td>
                        <td class="text-center">
                            @if ($srv->is_active)
                                <span class="badge bg-success-subtle text-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.services.edit', $srv->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $srv->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin ingin menghapus layanan {{ $srv->title }}?');">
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
                        <td colspan="5" class="text-center py-4 text-muted">Belum ada data layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($services->hasPages())
        <div class="card-footer bg-white px-4 py-3 border-top">
            {{ $services->links() }}
        </div>
    @endif
</div>
@endsection