<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [ReviewController::class, 'index'])->name('landing');
Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

// Admin Auth Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected Admin Routes
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/export/csv', [AdminController::class, 'exportCsv'])->name('admin.export.csv');
    Route::get('/export/pdf', [AdminController::class, 'exportPdf'])->name('admin.export.pdf');
});
