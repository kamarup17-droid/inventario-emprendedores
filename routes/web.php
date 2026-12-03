<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

Route::get('/', fn () => redirect ()->route('dashboard'));

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});

// Productos: el administrador y el vendedor pueden consultar la lista
Route::middleware(['auth', 'role:administrador,vendedor'])->group(function () {
    Route::get('products', [ProductController::class, 'index'])->name('products.index');
});

// Productos: solo el administrador crea, edita y elimina
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('products', ProductController::class)->except(['index', 'show']);
});
// Movimientos de stock: el administrador y el vendedor pueden consultar el historial
Route::middleware(['auth', 'role:administrador,vendedor'])->group(function () {
    Route::resource('stock-movements', StockMovementController::class)->only('index');
});

// Movimientos de stock: solo el administrador los registra
Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::resource('stock-movements', StockMovementController::class)->only(['create', 'store']);
});
// Ventas: el administrador y el vendedor pueden registrar y consultar ventas
Route::middleware(['auth', 'role:administrador,vendedor'])->group(function () {
    Route::resource('sales', SaleController::class)->only(['index', 'create', 'store', 'show']);
    Route::get('sales/{sale}/receipt', [SaleController::class, 'receipt'])->name('sales.receipt');
});

require __DIR__.'/auth.php';
