<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanAjarController;
use App\Http\Controllers\AuthController;

// Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Hanya bisa diakses jika sudah login)
Route::middleware(['auth'])->group(function () {
    Route::get('/', [BahanAjarController::class, 'index'])->name('dashboard');
    Route::get('/order', [BahanAjarController::class, 'orderForm'])->name('order.form');
    Route::post('/order/store', [BahanAjarController::class, 'store'])->name('order.store');
    Route::get('/stock', [BahanAjarController::class, 'stockList'])->name('stock.list');
    Route::get('/tracking', [BahanAjarController::class, 'trackingDo'])->name('tracking.do');
    Route::get('/shipping-history', [BahanAjarController::class, 'shippingHistory'])->name('shipping.history');
    Route::get('/stock/edit/{id}', [BahanAjarController::class, 'edit'])->name('stock.edit');
});
