<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDokumenController;
use App\Http\Controllers\Admin\AdminJenisSuratController;
use App\Http\Controllers\Admin\AdminPengajuanController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Halaman beranda katalog layanan publik
Route::get('/', [HomeController::class, 'index'])->name('home');

// Autentikasi Web Admin (Publik / Tamu)
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.submit');
});

// Route Web Admin Terproteksi (Khusus Admin yang terautentikasi session web)
Route::middleware(['auth:web', 'role:admin'])->prefix('admin')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Pengelolaan Pengajuan Surat
    Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('admin.pengajuan.index');
    Route::get('/pengajuan/{id}', [AdminPengajuanController::class, 'show'])->name('admin.pengajuan.show');
    Route::patch('/pengajuan/{id}/status', [AdminPengajuanController::class, 'updateStatus'])->name('admin.pengajuan.status');

    // Buka Dokumen Privat
    Route::get('/dokumen/{id}', [AdminDokumenController::class, 'show'])->name('admin.dokumen.show');

    // Pengelolaan Jenis Surat
    Route::get('/jenis-surat', [AdminJenisSuratController::class, 'index'])->name('admin.jenis-surat.index');
    Route::get('/jenis-surat/create', [AdminJenisSuratController::class, 'create'])->name('admin.jenis-surat.create');
    Route::post('/jenis-surat', [AdminJenisSuratController::class, 'store'])->name('admin.jenis-surat.store');
    Route::get('/jenis-surat/{id}/edit', [AdminJenisSuratController::class, 'edit'])->name('admin.jenis-surat.edit');
    Route::put('/jenis-surat/{id}', [AdminJenisSuratController::class, 'update'])->name('admin.jenis-surat.update');
    Route::patch('/jenis-surat/{id}/toggle-aktif', [AdminJenisSuratController::class, 'toggleAktif'])->name('admin.jenis-surat.toggle-aktif');
});
