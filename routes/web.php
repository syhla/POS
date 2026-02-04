<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\TransactionsController; 
use App\Http\Controllers\LaporanController; 


// Route default
Route::get('/', fn() => view('welcome'));

// Route login dan logout
Route::get('/login', fn() => view('login'))->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Middleware untuk autentikasi
Route::middleware(['auth'])->group(function () {

    // Admin routes
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    
    // Kasir routes
    Route::get('/kasir/dashboard', [KasirController::class, 'dashboard'])->name('kasir.dashboard');

    // Categories & Products routes
    Route::resource('categories', CategoriesController::class);
    Route::resource('products', ProductsController::class);

    // Transactions routes
    Route::resource('transactions', TransactionsController::class);

    // Laporan route
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
});
