<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/tentang', [SiteController::class, 'about'])->name('about');

Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
Route::patch('/pesanan/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
