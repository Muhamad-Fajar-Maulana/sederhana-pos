<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\StockInController;

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

// Categories
Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit', 'update']);

// Products
Route::resource('products', ProductController::class);

// POS
Route::get('/kasir', [PosController::class, 'index'])->name('pos.index');
Route::post('/kasir/checkout', [PosController::class, 'checkout'])->name('pos.checkout');
Route::post('/kasir/barcode', [PosController::class, 'searchBarcode'])->name('pos.barcode');
Route::post('/kasir/hold', [PosController::class, 'holdOrder'])->name('pos.hold');
Route::get('/kasir/resume/{id}', [PosController::class, 'resumeOrder'])->name('pos.resume');
Route::delete('/kasir/held/{id}', [PosController::class, 'deleteHeldOrder'])->name('pos.deleteHeld');

// Transactions
Route::get('/riwayat-transaksi', [TransactionController::class, 'index'])->name('transactions.index');
Route::get('/riwayat-transaksi/{id}/struk', [TransactionController::class, 'receipt'])->name('transactions.receipt');
Route::get('/riwayat-transaksi/export-csv', [TransactionController::class, 'exportCsv'])->name('transactions.export');

// Stock In
Route::get('/suplai-barang', [StockInController::class, 'index'])->name('stockins.index');
Route::post('/suplai-barang', [StockInController::class, 'store'])->name('stockins.store');
