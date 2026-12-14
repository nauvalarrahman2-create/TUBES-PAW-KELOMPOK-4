<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\IncomingTransactionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth'])->group(function () {
    // Semua role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/transactions', [IncomingTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/reports/csv', [IncomingTransactionController::class, 'exportCsv'])->name('reports.csv');

    // Khusus admin gudang
    Route::middleware('role:storage_management')->group(function () {
        Route::resource('products', ProductController::class)->except(['show', 'create', 'edit']);
        Route::resource('stores', StoreController::class)->except(['show', 'create', 'edit']);
        Route::resource('vendors', VendorController::class)->except(['show', 'create', 'edit']);
        Route::post('/transactions', [IncomingTransactionController::class, 'store'])->name('transactions.store');
        Route::patch('/transactions/{transaction}/status', [IncomingTransactionController::class, 'updateStatus'])->name('transactions.status');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';