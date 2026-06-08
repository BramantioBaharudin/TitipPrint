<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/order', [OrderController::class, 'index'])->name('order');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// Admin Routes
Route::prefix('admin')->middleware('admin.basic')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/history', [AdminController::class, 'history'])->name('admin.history');
    Route::patch('/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::get('/orders/{order}/download', [AdminController::class, 'downloadFile'])->name('admin.orders.download');
});

