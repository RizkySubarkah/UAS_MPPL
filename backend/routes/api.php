<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DokumenController;
use App\Http\Controllers\JenisSuratController;
use App\Http\Controllers\PengajuanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

// FR-03: Jenis surat aktif untuk publik
Route::get('/jenis-surat', [JenisSuratController::class, 'index']);
Route::get('/jenis-surat/{id}', [JenisSuratController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Protected Routes (Bearer Token Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);

    // FR-04 & FR-07: Pengajuan Surat (Warga / Admin)
    Route::get('/pengajuan', [PengajuanController::class, 'index']);
    Route::post('/pengajuan', [PengajuanController::class, 'store']);
    Route::get('/pengajuan/{id}', [PengajuanController::class, 'show']);

    // FR-05 & FR-06: Dokumen Persyaratan (Upload, List, Download)
    Route::post('/pengajuan/{id}/dokumen', [DokumenController::class, 'store']);
    Route::get('/pengajuan/{id}/dokumen', [DokumenController::class, 'index']);
    Route::get('/dokumen/{id}', [DokumenController::class, 'show']);

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/ping', function (Request $request) {
            return response()->json([
                'message' => 'Admin ping berhasil.',
                'data' => [
                    'admin' => $request->user()->nama,
                ],
            ]);
        });

        // FR-09: Pengelolaan jenis surat oleh Admin
        Route::get('/jenis-surat', [JenisSuratController::class, 'adminIndex']);
        Route::post('/jenis-surat', [JenisSuratController::class, 'store']);
        Route::match(['put', 'patch'], '/jenis-surat/{id}', [JenisSuratController::class, 'update']);
        Route::patch('/jenis-surat/{id}/aktif', [JenisSuratController::class, 'updateStatus']);

        // FR-08: Pemeriksaan dan Keputusan Admin
        Route::get('/ringkasan', [PengajuanController::class, 'ringkasan']);
        Route::patch('/pengajuan/{id}/status', [PengajuanController::class, 'updateStatus']);
    });
});
