<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Middleware\RoleMiddleware;

/*
|--------------------------------------------------------------------------
| Redirect awal
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect('/login'));

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // ✅ FIX ERROR RESOURCE (TANPA UBAH STRUKTUR LAMA)
    Route::resource('/admin/poli', PoliController::class)
        ->names('admin.poli');

    Route::resource('/admin/dokter', DokterController::class)
        ->names('admin.dokter');

    // Antrian
    Route::get('/admin/antrian', [AdminController::class, 'antrianIndex'])
        ->name('admin.antrian.index');

    Route::post('/admin/antrian/{antrian}/update-status', [AdminController::class, 'updateStatus'])
        ->name('admin.antrian.updateStatus');

    Route::post('/admin/antrian/panggil-berikutnya', [AdminController::class, 'panggilBerikutnya'])
        ->name('admin.antrian.panggilBerikutnya');
});

/*
|--------------------------------------------------------------------------
| USER / PASIEN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', RoleMiddleware::class . ':user'])->group(function () {

    Route::get('/pasien/dashboard', [PasienController::class, 'dashboard'])
        ->name('pasien.dashboard');

    Route::get('/pasien/antrian', [PasienController::class, 'antrianIndex'])
        ->name('pasien.antrian.index');

    Route::post('/pasien/antrian', [PasienController::class, 'daftarAntrian'])
        ->name('pasien.antrian.store');

    Route::post('/pasien/antrian/{antrian}/cancel', [PasienController::class, 'cancelAntrian'])
        ->name('pasien.antrian.cancel');
});
