<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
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

// Fitur khusus penjual
Route::middleware(['auth', 'role:penjual'])->group(function () {

    // Kelola toko
    Route::get('/toko-saya', [TokoController::class, 'mine'])->name('toko.saya');
    Route::post('/toko-saya', [TokoController::class, 'save']);
    Route::delete('/toko-saya', [TokoController::class, 'destroy']);

    // Kelola makanan
    Route::get('/makanan-saya', [MakananController::class, 'mine'])->name('makanan.saya');
    Route::get('/makanan-saya/create', [MakananController::class, 'create'])->name('makanan.create');
    Route::post('/makanan-saya', [MakananController::class, 'store'])->name('makanan.store');
    Route::get('/makanan-saya/{makanan}/edit', [MakananController::class, 'edit'])->whereNumber('makanan')->name('makanan.edit');
    Route::put('/makanan-saya/{makanan}', [MakananController::class, 'update'])->whereNumber('makanan')->name('makanan.update');
    Route::delete('/makanan-saya/{makanan}', [MakananController::class, 'destroy'])->whereNumber('makanan')->name('makanan.destroy');
});