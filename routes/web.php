<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductClientController;
use Illuminate\Support\Facades\Route;

// 1. Route halaman utama
Route::get('/', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('home');

// 2. Route Dashboard bawaan Breeze
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Route CRUD Mahasiswa
Route::middleware('auth')->group(function () {
    Route::resource('mahasiswa', MahasiswaController::class);
});

// 4. Route Produk untuk semua user yang login
Route::middleware('auth')->group(function () {
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/{id}', [ProductController::class, 'show'])
        ->whereNumber('id')
        ->name('products.show');
});

// 5. Route CRUD Products khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    // Menampilkan form tambah produk
    Route::get('/products/create', [ProductController::class, 'create'])
        ->name('products.create');

    // Menyimpan produk baru
    Route::post('/products', [ProductController::class, 'store'])
        ->name('products.store');

    // Menampilkan form edit produk
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])
        ->whereNumber('id')
        ->name('products.edit');

    // Memperbarui produk
    Route::put('/products/{id}', [ProductController::class, 'update'])
        ->whereNumber('id')
        ->name('products.update');

    // Menghapus produk
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])
        ->whereNumber('id')
        ->name('products.destroy');
});

// 6. Route halaman About
Route::view('/about', 'about')->name('about');

// 7. Route Profile bawaan Laravel Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});


Route::prefix('client/products')
    ->name('client.products.')
    ->group(function () {
        Route::get('/', [ProductClientController::class, 'index'])->name('index');
        Route::get('/create', [ProductClientController::class, 'create'])->name('create');
        Route::post('/', [ProductClientController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ProductClientController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ProductClientController::class, 'update'])->name('update');
        Route::delete('/{id}', [ProductClientController::class, 'destroy'])->name('destroy');
    });
    
// 8. Route autentikasi Login dan Register
require __DIR__.'/auth.php';
