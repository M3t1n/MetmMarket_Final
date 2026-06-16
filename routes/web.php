<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;

Route::get('/dashboard', [ProductController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
use App\Http\Controllers\CartController;

// Sepet Rotaları
Route::get('/sepet', [CartController::class, 'index'])->name('cart.index');
Route::get('/sepet/ekle/{id}', [CartController::class, 'add'])->name('cart.add');
Route::get('/sepet/sil/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/sepet/tamamla', [CartController::class, 'checkout'])->name('cart.checkout');
use App\Http\Controllers\Admin\ProductController as AdminProductController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Ürün ekleme formu rotası
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
    // Ürünü kaydetme rotası
    Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
});