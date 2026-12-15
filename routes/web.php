<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

Route::resource('buku', BukuController::class);

Route::resource('kategori', KategoriController::class);

// Laporan koleksi (bisa dicetak)
Route::get('/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

// Halaman informasi
Route::view('/dokumentasi-api', 'halaman.api-docs')->name('api.docs');
Route::view('/tentang', 'halaman.tentang')->name('tentang');
