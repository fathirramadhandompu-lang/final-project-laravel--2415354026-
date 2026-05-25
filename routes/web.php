<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Route Dashboard Utama
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Route Web Manajemen data penuh
Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/subscription', [SubscriptionController::class, 'index'])->name('subscriptions.index');
Route::post('/subscription', [SubscriptionController::class, 'store']);
Route::post('/customers', [CustomerController::class, 'store']);