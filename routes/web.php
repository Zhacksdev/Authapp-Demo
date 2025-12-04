<?php

use App\Http\Controllers\ProfileController;
// 1. TAMBAHAN PENTING: Panggil Controller Produk
use App\Http\Controllers\ProductController; 
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Semua route di dalam sini butuh Login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. TAMBAHAN PENTING: Route untuk Produk
    // Ini otomatis membuat route: index, create, store, edit, update, destroy
    Route::resource('products', ProductController::class);
});

require __DIR__.'/auth.php';