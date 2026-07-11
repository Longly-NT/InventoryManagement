<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Feature 1: Admin Login
|--------------------------------------------------------------------------
*/
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/admins', [AuthController::class, 'register']);
    Route::get('/admins', [AuthController::class, 'index']);
    Route::put('/admins/{admin}', [AuthController::class, 'update']);
    Route::delete('/admins/{admin}', [AuthController::class, 'destroy']);

    /*
    |----------------------------------------------------------------
    | Feature 2: Product Management
    |----------------------------------------------------------------
    */
    Route::get('/products', [ProductController::class, 'index']);
    Route::post('/products', [ProductController::class, 'store']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::put('/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    /*
    |----------------------------------------------------------------
    | Feature 3: Stock Management
    |----------------------------------------------------------------
    */
    Route::get('/stock', [StockController::class, 'index']);
    Route::get('/stock/summary', [StockController::class, 'summary']);
    Route::post('/stock/in', [StockController::class, 'stockIn']);
    Route::post('/stock/out', [StockController::class, 'stockOut']);

    /*
    |----------------------------------------------------------------
    | Feature 4: Supplier Management
    |----------------------------------------------------------------
    */
    Route::get('/suppliers', [SupplierController::class, 'index']);
    Route::post('/suppliers', [SupplierController::class, 'store']);
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show']);
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update']);
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy']);

    /*
    |----------------------------------------------------------------
    | Feature 5: Tracking & History
    |----------------------------------------------------------------
    */
    Route::get('/tracking', [TrackingController::class, 'index']);
    Route::get('/tracking/summary', [TrackingController::class, 'summary']);

    /*
    |----------------------------------------------------------------
    | Feature 6: Dashboard
    |----------------------------------------------------------------
    */
    Route::get('/dashboard/overview', [DashboardController::class, 'overview']);
    Route::get('/dashboard/top-selling', [DashboardController::class, 'topSelling']);
    Route::get('/dashboard/low-stock', [DashboardController::class, 'lowStock']);
});
