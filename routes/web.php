<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PengadaanController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\LaporanController;

// LOGIN
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ADMIN
Route::middleware('role:admin')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/laporan/stok', [LaporanController::class, 'stok'])
        ->name('laporan.stok');

    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])
        ->name('laporan.penjualan');

    Route::get('/laporan/pengadaan', [LaporanController::class, 'pengadaan'])
        ->name('laporan.pengadaan');

    Route::get('/sql-function/harga-jual/{idbarang}', [LaporanController::class, 'hargaJual'])
        ->name('sql.function.harga-jual');

    Route::get('/sql-function/stok/{idbarang}', [LaporanController::class, 'stokBarang'])
        ->name('sql.function.stok');
});

// KASIR
Route::middleware('role:kasir')->group(function () {
    Route::get('/kasir', function () {
        return view('dashboard.kasir');
    })->name('kasir.dashboard');
});

// GUDANG
Route::middleware('role:gudang')->group(function () {
    Route::get('/gudang', function () {
        return view('dashboard.gudang');
    })->name('gudang.dashboard');
});

// ADMIN + GUDANG
Route::middleware('role:admin,gudang')->group(function () {
    Route::resource('barang', BarangController::class)
        ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    Route::get('/stok', [StokController::class, 'index'])
        ->name('stok');

    Route::get('/pengadaan', [PengadaanController::class, 'index'])
        ->name('pengadaan');

    Route::get('/pengadaan/create', [PengadaanController::class, 'create'])
        ->name('pengadaan.create');

    Route::post('/pengadaan', [PengadaanController::class, 'store'])
        ->name('pengadaan.store');

    Route::get('/penerimaan', [PenerimaanController::class, 'index'])
        ->name('penerimaan');

    Route::get('/penerimaan/create', [PenerimaanController::class, 'create'])
        ->name('penerimaan.create');

    Route::post('/penerimaan', [PenerimaanController::class, 'store'])
        ->name('penerimaan.store');
});

// ADMIN + KASIR
Route::middleware('role:admin,kasir')->group(function () {
    Route::get('/penjualan', [PenjualanController::class, 'index'])
        ->name('penjualan');

    Route::get('/penjualan/create', [PenjualanController::class, 'create'])
        ->name('penjualan.create');

    Route::post('/penjualan', [PenjualanController::class, 'store'])
        ->name('penjualan.store');
});
