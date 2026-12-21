<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TokoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TokoController::class, 'index']);
Route::get('/toko', [TokoController::class, 'index'])->name('toko.index');
Route::get('/toko/{toko}', [TokoController::class, 'show'])->whereNumber('toko')->name('toko.show');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:penjual'])->group(function () {
    Route::get('/toko-saya', [TokoController::class, 'mine'])->name('toko.saya');
    Route::post('/toko-saya', [TokoController::class, 'save']);
    Route::delete('/toko-saya', [TokoController::class, 'destroy']);
});
