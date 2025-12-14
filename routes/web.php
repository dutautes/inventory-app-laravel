<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;

Route::resource('categories', CategoryController::class);
Route::resource('items', ItemController::class);

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::middleware('auth')->group(function () {
    Route::resource('items', ItemController::class);
    Route::resource('categories', CategoryController::class);
});

Route::get('/', [ItemController::class, 'welcome'])->name('welcome');
Route::get('/items/user/{id}', [ItemController::class, 'showuser'])->name('items.showuser');

// Cart Routes (No Authentication Required)
Route::post('/cart', [CartController::class, 'store'])->name('cart.store'); // Add to cart
Route::get('/cart', [CartController::class, 'index'])->name('cart.index'); // View cart
Route::delete('/cart/{id}', [CartController::class, 'destroy'])->name('cart.destroy'); // Remove from cart
