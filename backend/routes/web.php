<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDokumenController;
use App\Http\Controllers\Admin\AdminPengajuanController;
use Illuminate\Support\Facades\Route;

// Pengalihan root ke login web admin
Route::get('/', function () {
    return redirect()->route('admin.login');
});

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
});
