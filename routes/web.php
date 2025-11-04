<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// ✅ ROUTE PRODUCT SESUAI STANDAR CRUD
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/product', [ProductController::class, 'index'])->name('product-index');         // Tampilkan semua produk
    Route::get('/product/create', [ProductController::class, 'create'])->name('product-create'); // Form tambah produk
    Route::post('/product', [ProductController::class, 'store'])->name('product-store');         // Simpan produk baru
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-show');       // Tampilkan detail produk
    Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product-edit');  // Form edit produk
    Route::put('/product/{id}', [ProductController::class, 'update'])->name('product-update');   // Update produk
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product-delete'); // Hapus produk
    Route::get('/product/{id}', [ProductController::class, 'show'])->name('product-detail'); // Product Detail
});

// ✅ Dashboard
Route::get('/dashboard', [ProductController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ✅ Hanya untuk admin
Route::middleware(['auth', 'verified', 'RoleCheck:admin'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Routes untuk export
Route::get('/export-excel', [ProductController::class, 'exportExcel'])->name('export.excel');
Route::get('/export/pdf', [ProductController::class, 'exportPdfDirect'])->name('export.pdf');
Route::get('/export/png', [ProductController::class, 'exportPngDirect'])->name('export.png');



require __DIR__.'/auth.php';
