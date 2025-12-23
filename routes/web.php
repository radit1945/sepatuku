<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminController; // Sudah digabung di sini
use Illuminate\Support\Facades\Route;

// --- 1. Route Auth ---
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/store', [AuthController::class, 'store'])->name('storeUser');
Route::post('/auth', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout'); 

// --- 2. Route Home & Search ---
Route::get('/', [ProductController::class, 'home'])->name('home');

// --- 3. Shortcut Route ---
Route::get('/men', function() {
    return redirect()->route('home', ['category_id' => 1]);
})->name('men');

Route::get('/women', function() {
    return redirect()->route('home', ['category_id' => 2]);
})->name('women');

Route::get('/kids', function() {
    return redirect()->route('home', ['category_id' => 3]);
})->name('kids');

// --- 4. Route Detail ---
Route::get('/detail/{id}', [ProductController::class, 'detail'])->name('detail');

// --- 5. Route Group (Butuh Login) ---
Route::middleware('auth')->group(function () {
    // Cart Features
    Route::get('/cart', [CartController::class, 'cart'])->name('cart');
    Route::post('/cart/store', [CartController::class, 'store'])->name('cartStore');
    Route::post('/discount', [CartController::class, 'discount'])->name('discount');
    Route::post('/cart/delete', [CartController::class, 'delete'])->name('cartDelete');

    // Order & Checkout Features
    Route::get('/order', [OrderController::class, 'order'])->name('order');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout');
});

// --- 6. Route Group KHUSUS ADMIN ---
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Kelola Pesanan
    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    // Route BARU: Update Status Pesanan
    Route::post('/orders/update-status/{id}', [AdminController::class, 'updateStatus'])->name('admin.updateStatus');
    
    // Kelola Katalog Produk
    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products/store', [AdminController::class, 'storeProduct'])->name('admin.storeProduct');
    Route::delete('/products/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.deleteProduct');
});