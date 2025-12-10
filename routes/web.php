<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController; // <-- Tambahkan ini

// Rute Halaman Depan
Route::get('/', [HomeController::class, 'index']);

// TAMBAHKAN: Rute Halaman Detail
Route::get('/product/{id}', [HomeController::class, 'show'])->name('product.detail');

// RUTE BARU UNTUK ADMIN/PRODUK
Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
Route::post('/products', [ProductController::class, 'store'])->name('products.store');

// RUTE BARU UNTUK EDIT & DELETE
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
