@extends('layouts.app')

@section('title', 'Tentang Kami - ' . \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution'))

@section('content')
<!-- Page Header -->
<section class="hero-section py-5">
    <div class="container py-3 text-center">
        <span class="badge bg-info text-dark fw-semibold px-3 py-2 rounded-pill mb-2">Profil Perusahaan</span>
        <h1 class="fw-bold display-6">Tentang {{ \App\Models\CompanySetting::getVal('company_name', 'Nusantara Digital Solution') }}</h1>
        <p class="text-light opacity-75 mx-auto mt-2" style="max-width: 650px;">
            {{ \App\Models\CompanySetting::getVal('company_tagline') }}
        </p>
    </div>
</section>

<!-- Profil & Visi Misi -->
<section class="py-5">
    <div class="container py-3">
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <h6 class="text-primary fw-bold text-uppercase">Siapa Kami</h6>
                <h2 class="fw-bold mb-3">Membangun Fondasi Digital yang Tangguh & Aman</h2>
                <p class="text-muted">
                    {{ \App\Models\CompanySetting::getVal('about_us') }}
                </p>
                <p class="text-muted mb-0">
                    Berbasis di {{ \App\Models\CompanySetting::getVal('address', 'Palembang, Sumatera Selatan') }}, kami melayani mitra korporasi, instansi pemerintahan, dan institusi pendidikan dalam mentransformasi proses bisnis ke dalam ekosistem digital modern.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-12">
                        <div class="p-4 bg-light rounded-4 border-start border-primary border-4">
                            <h5 class="fw-bold text-primary"><i class="bi bi-eye-fill me-2"></i>Visi Perusahaan</h5>
                            <p class="small text-muted mb-0">
                                Menjadi mitra rekayasa perangkat lunak dan konsultan keamanan siber terdepan di tingkat nasional yang mengedepankan inovasi dan standar keamanan global.
                            </p>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-4 bg-light rounded-4 border-start border-info border-4">
                            <h5 class="fw-bold text-dark"><i class="bi bi-bullseye me-2 text-info"></i>Misi Perusahaan</h5>
                            <ul class="small text-muted mb-0 ps-3">
                                <li>Merancang arsitektur aplikasi web yang skalabel, cepat, dan mudah dipelihara.</li>
                                <li>Menerapkan standar keamanan OWASP Top 10 pada setiap siklus pengembangan.</li>
                                <li>Memberikan pendampingan infrastruktur server dengan keandalan tinggi.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tim Engineer -->
        <div class="text-center mx-auto mb-4 pt-4 border-top" style="max-width: 600px;">
            <h6 class="text-primary fw-bold text-uppercase">Tim Inti</h6>
            <h3 class="fw-bold">Lead Engineer & Konsultan</h3>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card h-100 text-center p-4 rounded-4 shadow-sm service-card">
                    <div class="icon-box mx-auto mb-3 rounded-circle">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Ir. Agus Setiawan, M.Kom</h5>
                    <p class="text-primary small fw-semibold mb-2">Principal Software Architect</p>
                    <p class="text-muted small mb-0">Spesialis Full-Stack Laravel, Arsitektur Basis Data, dan Rekayasa Sistem Enterprise.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4 rounded-4 shadow-sm service-card">
                    <div class="icon-box mx-auto mb-3 rounded-circle">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Rizky Pratama, S.Kom</h5>
                    <p class="text-primary small fw-semibold mb-2">Lead Cybersecurity Analyst</p>
                    <p class="text-muted small mb-0">Spesialis Penetration Testing, Hardening Server Linux, dan Audit Keamanan API.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4 rounded-4 shadow-sm service-card">
                    <div class="icon-box mx-auto mb-3 rounded-circle">
                        <i class="bi bi-palette"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Nadia Maharani, S.Tr.Kom</h5>
                    <p class="text-primary small fw-semibold mb-2">Lead UI/UX & Frontend Engineer</p>
                    <p class="text-muted small mb-0">Spesialis Desain Sistem Antarmuka Responsif dan Pengalaman Pengguna.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection