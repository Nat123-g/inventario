<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

// --- RUTAS PÚBLICAS (Solo Login) ---
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- RUTAS PROTEGIDAS (Requieren entrar) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard 
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard'); // Ahora se llama 'dashboard' en lugar de '/'

    //  rutas de siempre (ahora protegidas con middleware 'auth')
    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('movements', MovementController::class);
});