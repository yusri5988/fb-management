<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CashflowController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SalesRegisterController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::prefix('inventory')->name('inventory.')->middleware('can:manage stock')->group(function () {
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('stock-movements', StockMovementController::class)->except(['show', 'edit', 'update']);
    });

    Route::prefix('accounting')->name('accounting.')->middleware('can:manage accounting')->group(function () {
        Route::resource('sales', SalesRegisterController::class)->except(['show']);
        Route::resource('expenses', ExpenseController::class)->except(['show']);
        Route::get('cashflow', [CashflowController::class, 'index'])->name('cashflow.index');
    });
});

require __DIR__.'/auth.php';
