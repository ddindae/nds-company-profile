<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PortfolioController; // <-- Baris ini yang tadi hilang!
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\InquiryController as AdminInquiryController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;

// Route Halaman Utama & Tentang Kami
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [HomeController::class, 'about'])->name('about');

// Route Katalog Portofolio & Halaman Detail Proyek berbasis Slug
Route::get('/portfolios', [PortfolioController::class, 'index'])->name('portfolios.index');
Route::get('/portfolios/{slug}', [PortfolioController::class, 'show'])->name('portfolios.show');

// Route Pemrosesan Form Kontak / Inquiry (HTTP POST + Rate Limit 3x per menit)
Route::post('/inquiries', [InquiryController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('inquiries.store');

    // 2. GUEST AUTHENTICATION ROUTES (Hanya Untuk yang Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
});

// 3. PROTECTED ADMIN PANEL ROUTES (Wajib Login / Middleware 'auth')
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Route Profil & Password dari Pertemuan 05
    Route::get('/profile', [DashboardController::class, 'editProfile'])->name('profile');
    Route::post('/profile/password', [DashboardController::class, 'updatePassword'])->name('profile.password');

    // Resource Routes untuk CRUD Layanan & Portofolio (tanpa method show)
    Route::resource('services', AdminServiceController::class)->except(['show']);
    Route::resource('portfolios', AdminPortfolioController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);

    // Manajemen Kotak Masuk (Inquiries)
    Route::get('/inquiries', [AdminInquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [AdminInquiryController::class, 'show'])->name('inquiries.show');
    Route::delete('/inquiries/{inquiry}', [AdminInquiryController::class, 'destroy'])->name('inquiries.destroy');

    // Pengaturan Global Profil Perusahaan
    Route::get('/settings', [AdminSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
});