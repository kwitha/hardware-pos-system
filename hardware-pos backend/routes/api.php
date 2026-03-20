<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CashierController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::post('/auth/login',    [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me',      [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Categories
    Route::apiResource('categories', CategoryController::class);

    // Products
    Route::get('/products/low-stock', [ProductController::class, 'lowStock']);
    Route::apiResource('products', ProductController::class);

    // Cashiers (admin only)
    Route::get('/cashiers',                    [CashierController::class, 'index']);
    Route::post('/cashiers',                   [CashierController::class, 'store']);
    Route::put('/cashiers/{cashier}',          [CashierController::class, 'update']);
    Route::delete('/cashiers/{cashier}',       [CashierController::class, 'destroy']);
    Route::patch('/cashiers/{cashier}/toggle', [CashierController::class, 'toggleStatus']);

    // Transactions (admin + cashier)
    Route::get('/transactions',               [TransactionController::class, 'index']);
    Route::post('/transactions',              [TransactionController::class, 'store']);
    Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);

    // Reports (admin only)
    Route::prefix('reports')->group(function () {
        Route::get('/summary',      [ReportController::class, 'summary']);
        Route::get('/top-products', [ReportController::class, 'topProducts']);
        Route::get('/by-cashier',   [ReportController::class, 'byCashier']);
        Route::get('/by-category',  [ReportController::class, 'byCategory']);
        Route::get('/low-stock',    [ReportController::class, 'lowStock']);
    });
});