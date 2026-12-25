# Portal Web Company Profile & CMS — Nusantara Digital Solution (NDS)

Aplikasi web *Full-Stack* berbasis **Laravel 11** yang dikembangkan sebagai studi kasus Ujian Akhir Semester (UAS) mata kuliah **Praktikum Rekayasa Web**. Sistem ini mencakup halaman depan publik (*Front-Facing*) yang dinamis dan panel manajemen konten (*Back-Office CMS*) yang aman.

## Fitur Utama Sistem
1. **Frontend Publik Responsif:** Landing page korporat, katalog portofolio ber-filter kategori, pencarian proyek, halaman detail berbasis slug SEO, serta formulir kontak aman anti-CSRF.
2. **Autentikasi Administrator Aman:** Sistem login terenkripsi Bcrypt, pencegahan *Session Fixation*, dan proteksi *Route Middleware*.
3. **Back-Office CMS Lengkap:**
   - Manajemen Layanan (*Services CRUD*).
   - Manajemen Portofolio Proyek berelasi kategori (*Portfolios CRUD*).
   - Manajemen Kategori Solusi (*Categories CRUD*).
   - Kotak Masuk Pesan Masuk (*Inquiries Inbox*) dengan status baca otomatis.
   - Panel Pengaturan Global Situs (*Dynamic Company Settings*).
4. **Hardening Keamanan:** HTTP Security Headers Middleware (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`) dan perlindungan *Stored XSS*.

## Panduan Instalasi & Setup Lokal (Local Development)

1. **Clone Repositori:**
   ```bash
   git clone [https://github.com/ddindae/nds-company-profile.git](https://github.com/ddindae/nds-company-profile.git)
   cd nds-company-profile