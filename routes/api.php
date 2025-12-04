<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 1. PENTING: Import Controller API dan beri nama alias 'ApiProductController'
// Ini harus dilakukan karena nama asli filenya adalah ProductController (sama dengan yang web)
use App\Http\Controllers\Api\ProductController as ApiProductController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// 2. MASUKKAN KODE DARI MODUL DI SINI
// Cukup pakai satu baris ini, dia sudah mencakup index, store, show, update, destroy.
Route::apiResource('products', ApiProductController::class);