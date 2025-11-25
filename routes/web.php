<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return view('welcome');
});

// Dashboard bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ====== ROUTE PRODUCT KAMU TARUH DI SINI ======

// Route untuk daftar produk (public)
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

// Route untuk Admin (pakai auth + prefix /admin)
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class)->except(['show']);
});

// ====== ROUTE PROFILE BAWAAN BREEZE ======

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Route auth (login, register, logout) dari Breeze
require __DIR__.'/auth.php';
