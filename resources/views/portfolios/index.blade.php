@extends('layouts.app')

@section('title', 'Katalog Portofolio - ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')
<!-- Header Banner Kecil -->
<section class="bg-dark text-white py-5 border-bottom">
    <div class="container py-2">
        <h1 class="fw-bold mb-2">Katalog Portofolio Proyek</h1>
        <p class="text-secondary mb-0">Daftar implementasi sistem informasi, infrastruktur cloud, dan audit keamanan siber oleh tim kami.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Form Pencarian Kata Kunci (Tantangan Mandiri Tugas 1) -->
        <form action="{{ route('portfolios.index') }}" method="GET" class="mb-4">
            @if ($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory }}">
            @endif
            <div class="input-group shadow-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-start-0"
                       placeholder="Cari judul proyek atau nama klien (misal: Akademik, QRIS, CyberShield)...">
                @if (!empty($search))
                    <a href="{{ route('portfolios.index', $activeCategory ? ['category' => $activeCategory] : []) }}"
                       class="btn btn-outline-secondary">Reset</a>
                @endif
                <button type="submit" class="btn btn-primary px-4 fw-semibold">Cari</button>
            </div>
        </form>

        <!-- Navigasi Filter Kategori Dinamis -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-5 pb-3 border-bottom">
            <span class="small fw-semibold text-muted me-2"><i class="bi bi-funnel-fill me-1"></i>Filter Kategori:</span>
            <a href="{{ route('portfolios.index', $search ? ['search' => $search] : []) }}"
               class="btn btn-sm rounded-pill px-3 {{ !$activeCategory ? 'btn-primary' : 'btn-outline-secondary' }}">
                Semua Proyek
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('portfolios.index', array_filter(['category' => $cat->slug, 'search' => $search])) }}"
                   class="btn btn-sm rounded-pill px-3 {{ $activeCategory === $cat->slug ? 'btn-primary' : 'btn-outline-secondary' }}">
                    {{ $cat->name }} ({{ $cat->portfolios_count }})
                </a>
            @endforeach
        </div>

        <!-- Grid Daftar Portofolio -->
        <div class="row g-4">
            @forelse ($portfolios as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 rounded-4 overflow-hidden portfolio-card shadow-sm">
                        <div class="bg-light d-flex align-items-center justify-content-center border-bottom" style="height: 190px;">
                            <i class="bi bi-window-desktop display-4 text-primary opacity-50"></i>
                        </div>
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="mb-2">
                                <span class="badge bg-primary-subtle text-primary">{{ $item->category->name }}</span>
                            </div>
                            <h5 class="fw-bold">{{ $item->title }}</h5>
                            <p class="text-muted small flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($item->description, 110) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-3">
                                <small class="text-secondary">{{ $item->client_name }}</small>
                                <a href="{{ route('portfolios.show', $item->slug) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Baca Studi Kasus
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="p-5 bg-light rounded-4 border">
                        <i class="bi bi-inbox display-4 text-muted"></i>
                        <h5 class="mt-3 fw-bold">Belum Ada Proyek Ditemukan</h5>
                        <p class="text-muted small mb-3">Silakan pilih kategori lainnya, ubah kata kunci pencarian, atau kembali melihat seluruh proyek.</p>
                        <a href="{{ route('portfolios.index') }}" class="btn btn-primary btn-sm rounded-pill px-4">Reset Filter</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection