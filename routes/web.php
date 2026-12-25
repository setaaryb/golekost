<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\Owner\OwnerController;
use App\Http\Controllers\Pelanggan\SewaController;
use Illuminate\Support\Facades\Route;

Route::pattern('id', '[0-9]+');
Route::pattern('kos', '[0-9]+');

Route::get('/', [KatalogController::class, 'beranda'])->name('beranda');
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog.index');
Route::get('/katalog/{kos}', [KatalogController::class, 'show'])->name('katalog.show');
Route::view('/bantuan', 'bantuan.index')->name('bantuan');

Route::middleware('guest')->group(function () {
    Route::view('/masuk', 'auth.masuk')->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk.proses');
    Route::post('/daftar', [AuthController::class, 'daftar'])->middleware('throttle:10,1')->name('daftar.proses');
    Route::view('/admin/masuk', 'auth.admin')->name('admin.login');
    Route::post('/admin/masuk', [AuthController::class, 'masukAdmin'])->name('admin.login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('logout');
    Route::view('/profil', 'shared.profil')->name('profil');

    Route::middleware('role:pelanggan,owner')->group(function () {
        Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
        Route::post('/chat', [ChatController::class, 'store'])->middleware('throttle:30,1')->name('chat.store');
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan', [LaporanController::class, 'store'])->middleware('throttle:10,1')->name('laporan.store');
    });

    Route::middleware('role:pelanggan')->group(function () {
        Route::controller(SewaController::class)->group(function () {
            Route::get('/pelanggan', 'beranda')->name('pelanggan.beranda');
            Route::post('/katalog/{kos}/sewa', 'sewa')->name('pelanggan.sewa');
            Route::get('/pelanggan/transaksi', 'transaksi')->name('pelanggan.transaksi');
            Route::get('/pelanggan/transaksi/{id}', 'nota')->name('pelanggan.nota');
            Route::get('/pelanggan/transaksi/{id}/bayar', 'bayar')->name('pelanggan.bayar');
            Route::post('/pelanggan/transaksi/{id}/bayar', 'prosesBayar')->name('pelanggan.bayar.proses');
            Route::post('/pelanggan/ulasan/{kos}', 'ulasan')->name('pelanggan.ulasan.store');
        });
    });

    Route::middleware('role:owner')->controller(OwnerController::class)->group(function () {
        Route::get('/pemilik', 'beranda')->name('owner.beranda');
        Route::get('/pemilik/kos', 'index')->name('owner.kos.index');
        Route::get('/pemilik/kos/baru', 'create')->middleware('aktif')->name('owner.kos.create');
        Route::post('/pemilik/kos', 'store')->middleware('aktif')->name('owner.kos.store');
        Route::get('/pemilik/kos/{kos}/edit', 'edit')->name('owner.kos.edit');
        Route::put('/pemilik/kos/{kos}', 'update')->middleware('aktif')->name('owner.kos.update');
        Route::get('/pemilik/pesanan', 'pesanan')->name('owner.pesanan');
        Route::patch('/pemilik/pesanan/{id}', 'jawab')->middleware('aktif')->name('owner.pesanan.update');
        Route::get('/pemilik/saldo', 'saldo')->name('owner.saldo');
        Route::post('/pemilik/saldo', 'tarik')->middleware('aktif')->name('owner.saldo.tarik');
        Route::get('/pemilik/saldo/{id}', 'nota')->name('owner.saldo.nota');
        Route::get('/pemilik/transaksi', 'transaksi')->name('owner.transaksi');
    });

    Route::middleware('role:admin')->prefix('admin')->controller(AdminController::class)->group(function () {
        Route::get('/', 'beranda')->name('admin.beranda');
        Route::get('/pemilik', 'pemilik')->name('admin.pemilik');
        Route::patch('/pemilik/{id}', 'validasi')->name('admin.pemilik.validasi');
        Route::get('/listing', 'listing')->name('admin.listing');
        Route::patch('/listing/{id}', 'moderasiListing')->name('admin.listing.moderasi');
        Route::get('/ulasan', 'ulasan')->name('admin.ulasan');
        Route::patch('/ulasan/{id}', 'toggleUlasan')->name('admin.ulasan.toggle');
        Route::get('/pengguna', 'users')->name('admin.users');
        Route::patch('/pengguna/{id}', 'moderasiUser')->name('admin.users.moderasi');
        Route::get('/laporan', 'laporan')->name('admin.laporan');
        Route::patch('/laporan/{id}', 'tanggapi')->name('admin.laporan.tanggapi');
        Route::get('/transaksi', 'transaksi')->name('admin.transaksi');
    });
});
