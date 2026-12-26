<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\DetailPeminjamanController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('anggota', AnggotaController::class)->parameters([
        'anggota' => 'anggota',
    ]);
    Route::resource('kategori', KategoriController::class)->parameters([
        'kategori' => 'kategori',
    ]);
    Route::resource('buku', BukuController::class)->parameters([
        'buku' => 'buku',
    ]);
    Route::resource('peminjaman', PeminjamanController::class)->parameters([
        'peminjaman' => 'peminjaman',
    ]);
    Route::resource('detail-peminjaman', DetailPeminjamanController::class)
        ->only(['index', 'store', 'destroy'])
        ->parameters([
            'detail-peminjaman' => 'detailPeminjaman',
        ]);
});
