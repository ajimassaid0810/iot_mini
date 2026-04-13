<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FryLogController;
use App\Http\Controllers\PresetController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login')->name('home');

Route::middleware('auth')->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
    Route::resource('products', ProductController::class)->except('show');
    Route::resource('presets', PresetController::class)->except('show');
    Route::resource('fry-logs', FryLogController::class)->except('show');
    Route::resource('sales', SaleController::class)->except('show');
});
