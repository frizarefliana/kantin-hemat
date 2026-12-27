<?php

use App\Http\Controllers\Api\KatalogController;
use Illuminate\Support\Facades\Route;

// Semua alamat di sini diawali /api. Dokumentasi: docs/api-documentation.md
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/makanan', [KatalogController::class, 'makanan']);
    Route::get('/makanan/{id}', [KatalogController::class, 'detail'])->whereNumber('id');
    Route::get('/makanan/{id}/stok', [KatalogController::class, 'stok'])->whereNumber('id');
    Route::get('/kategori', [KatalogController::class, 'kategori']);
});
