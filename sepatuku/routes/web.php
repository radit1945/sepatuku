<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Route Auth
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register/store', [AuthController::class, 'store'])->name('storeUser');
Route::post('/auth', [AuthController::class, 'authenticate'])->name('authenticate');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Home
Route::get('/', [ProductController::class, 'home'])->name('home');

// Route Category Filter
Route::get('/category/{id}', [ProductController::class, 'filter'])->name('filter');

// Shortcut route untuk Men & Women
Route::get('/men', function() {
    return redirect()->route('filter', ['id' => 1]);
})->name('men');

Route::get('/women', function() {
    return redirect()->route('filter', ['id' => 2]);
})->name('women');

// Route Detail
Route::get('/detail/{id}', [ProductController::class, 'detail'])->name('detail');

// Route Cart
Route::get('/cart', [CartController::class, 'cart'])->name('cart')->middleware('auth');
Route::post('/cart/store', [CartController::class, 'store'])->name('cartStore')->middleware('auth');
Route::post('/discount', [CartController::class, 'discount'])->name('discount')->middleware('auth');
Route::post('/cart/delete', [CartController::class, 'delete'])->name('cartDelete')->middleware('auth');

// Route Order
Route::get('/order', [OrderController::class, 'order'])->name('order')->middleware('auth');
Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout')->middleware('auth');
