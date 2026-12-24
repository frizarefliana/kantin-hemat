<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DasborController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PesananController;
use App\Http\Controllers\PesananMasukController;
use App\Http\Controllers\TokoController;
use App\Http\Controllers\MakananController;
use Illuminate\Support\Facades\Route;

// Beranda dan toko
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
Route::get('/toko/{toko}', [TokoController::class, 'show'])->whereNumber('toko')->name('toko.show');

// Katalog dan detail makanan
Route::get('/makanan', [MakananController::class, 'index'])->name('makanan.index');
Route::get('/makanan/{makanan}', [MakananController::class, 'show'])->whereNumber('makanan')->name('makanan.show');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Fitur khusus mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/akun', [DasborController::class, 'mahasiswa'])->name('akun');
    Route::put('/akun', [DasborController::class, 'simpanProfil'])->name('akun.simpan');

    Route::get('/makanan/{makanan}/pesan', [PesananController::class, 'mulai'])->whereNumber('makanan')->name('pesanan.mulai');
    Route::post('/makanan/{makanan}/pesan', [PesananController::class, 'store'])->whereNumber('makanan')->middleware('throttle:20,1')->name('pesanan.store');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}', [PesananController::class, 'show'])->whereNumber('pesanan')->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/batal', [PesananController::class, 'batal'])->whereNumber('pesanan')->name('pesanan.batal');
});

// Fitur khusus admin: kelola mitra toko
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('mitra', MitraController::class)->except('show')->parameters(['mitra' => 'toko']);
    Route::patch('/mitra/{id}/pulihkan', [MitraController::class, 'pulihkan'])->whereNumber('id')->name('mitra.pulihkan');
});

// Fitur khusus penjual
Route::middleware(['auth', 'role:penjual'])->group(function () {

    Route::get('/dasbor', [DasborController::class, 'penjual'])->name('dasbor');

    // Pesanan masuk
    Route::get('/pesanan-masuk', [PesananMasukController::class, 'index'])->name('pesanan-masuk.index');
    Route::get('/pesanan-masuk/{pesanan}', [PesananMasukController::class, 'show'])->whereNumber('pesanan')->name('pesanan-masuk.show');
    Route::patch('/pesanan-masuk/{pesanan}', [PesananMasukController::class, 'update'])->whereNumber('pesanan')->name('pesanan-masuk.update');

    // Kelola toko
    Route::get('/toko-saya', [TokoController::class, 'mine'])->name('toko.saya');
    Route::post('/toko-saya', [TokoController::class, 'save']);
    Route::delete('/toko-saya', [TokoController::class, 'destroy']);

    // Kelola kategori
    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'update', 'destroy']);

    // Kelola makanan
    Route::get('/makanan-saya', [MakananController::class, 'mine'])->name('makanan.saya');
    Route::get('/makanan-saya/create', [MakananController::class, 'create'])->name('makanan.create');
    Route::post('/makanan-saya', [MakananController::class, 'store'])->name('makanan.store');
    Route::get('/makanan-saya/{makanan}/edit', [MakananController::class, 'edit'])->whereNumber('makanan')->name('makanan.edit');
    Route::put('/makanan-saya/{makanan}', [MakananController::class, 'update'])->whereNumber('makanan')->name('makanan.update');
    Route::delete('/makanan-saya/{makanan}', [MakananController::class, 'destroy'])->whereNumber('makanan')->name('makanan.destroy');
});