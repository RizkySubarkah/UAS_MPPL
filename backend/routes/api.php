<?php

use App\Http\Controllers\AuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

/*
|--------------------------------------------------------------------------
| Protected Routes (Bearer Token Sanctum)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    // Route uji coba middleware role:admin (CP-4)
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/ping', function (Request $request) {
            return response()->json([
                'message' => 'Admin ping berhasil.',
                'data' => [
                    'admin' => $request->user()->nama,
                ],
            ]);
        });
    });
});
