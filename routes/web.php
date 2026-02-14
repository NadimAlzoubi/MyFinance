<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('categories', CategoryController::class)->except(['show', 'edit', 'create']);
    Route::resource('expenses', ExpenseController::class)->except(['show', 'edit', 'create']);
    Route::resource('wallets', \App\Http\Controllers\WalletController::class)->except(['show', 'edit', 'create']);
    
    Route::get('/reports/monthly', [ReportController::class, 'index'])->name('reports.monthly.index');
    Route::get('/reports/monthly/export', [ReportController::class, 'export'])->name('reports.monthly.export');
});


require __DIR__.'/auth.php';