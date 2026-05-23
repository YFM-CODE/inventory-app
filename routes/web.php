<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

// Auth
Route::get('/',       [AuthController::class, 'showLogin'])->name('login');
Route::get('/login',  [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Items
    Route::get('/items',           [ItemController::class, 'index'])->name('items.index');
    Route::get('/items/create',    [ItemController::class, 'create'])->name('items.create');
    Route::get('/items/{item}',    [ItemController::class, 'show'])->name('items.show');

    Route::middleware('role:admin')->group(function () {
        Route::post('/items',              [ItemController::class, 'store'])->name('items.store');
        Route::get('/items/{item}/edit',   [ItemController::class, 'edit'])->name('items.edit');
        Route::put('/items/{item}',        [ItemController::class, 'update'])->name('items.update');
        Route::delete('/items/{item}',     [ItemController::class, 'destroy'])->name('items.destroy');
    });

    // Stock Movements
    Route::get('/stock',                              [StockMovementController::class, 'index'])->name('stock.index');
    Route::get('/stock/create',                       [StockMovementController::class, 'create'])->name('stock.create');
    Route::post('/stock',                             [StockMovementController::class, 'store'])->name('stock.store');
    Route::post('/stock/{stockMovement}/approve',     [StockMovementController::class, 'approve'])->name('stock.approve')->middleware('role:admin');
    Route::post('/stock/{stockMovement}/reject',      [StockMovementController::class, 'reject'])->name('stock.reject')->middleware('role:admin');

    // Reports
    Route::get('/reports',          [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/excel',    [ReportController::class, 'exportExcel'])->name('reports.excel');
    Route::get('/reports/pdf',      [ReportController::class, 'exportPdf'])->name('reports.pdf');

    // Users (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/users',           [UserController::class, 'index'])->name('users.index');
        Route::post('/users',          [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}',    [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});