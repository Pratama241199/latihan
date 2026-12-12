<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

// Halaman login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

});

// Halaman yang harus login terlebih dahulu
Route::middleware('auth')->group(function () {

    // Menampilkan produk
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    // Menambahkan produk
    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    // Mengedit produk
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
        ->name('products.edit');

    // Memperbarui produk
    Route::put('/products/{product}', [ProductController::class, 'update'])
        ->name('products.update');

    // Menghapus produk
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])
        ->name('products.destroy');

    // Export laporan PDF
    Route::get('/products/export-pdf', [ProductController::class, 'exportPdf'])
        ->name('products.exportPdf');
        
    // Halaman transaksi
    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');
    
    // Halaman riwayat transaksi
    Route::get('/history', [TransactionController::class, 'history'])
        ->name('transactions.history');

    // Simpan transaksi
    Route::post('/transactions', [TransactionController::class, 'store'])
        ->name('transactions.store');

    // Hapus transaksi
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy'])
        ->name('transactions.destroy');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});