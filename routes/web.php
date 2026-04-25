<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController; 
use App\Http\Controllers\CategoryController; 
use App\Http\Controllers\AboutController;   
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    
    // --- Route untuk SEMUA USER (Admin & User biasa) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/about', [AboutController::class, 'index'])->name('about');

    // User & Admin bisa melihat daftar produk
    Route::get('/product', [ProductController::class, 'index'])->name('product.index');


    // --- Route KHUSUS ADMIN (Akses Manipulasi Data) ---
    Route::middleware('can:manage-category')->group(function () {
        
        // Rute Product Create & Store harus di ATAS rute {product} agar tidak 404
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product', [ProductController::class, 'store'])->name('product.store');
        
        // Rute Edit, Update, Delete
        Route::get('/product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/{product}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/delete/{product}', [ProductController::class, 'delete'])->name('product.delete');

        // Admin Category CRUD (Lengkap)
        Route::get('/category', [CategoryController::class, 'index'])->name('category.index');
        Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
        Route::post('/category', [CategoryController::class, 'store'])->name('category.store');
        Route::get('/category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
        Route::put('/category/{category}', [CategoryController::class, 'update'])->name('category.update');
        Route::delete('/category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
    });

    // User & Admin bisa melihat detail produk
    Route::get('/product/{product}', [ProductController::class, 'show'])->name('product.show');
});

require __DIR__.'/auth.php';