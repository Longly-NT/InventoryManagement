<?php
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\SupplierWebController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [WebAuthController::class, 'show'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
 Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
 Route::resource('products', ProductController::class);
 Route::get('/stock', [StockController::class, 'index'])->name('stock.index');
 Route::post('/stock/in', [StockController::class, 'stockIn'])->name('stock.in');
 Route::post('/stock/out', [StockController::class, 'stockOut'])->name('stock.out');
 Route::resource('suppliers', SupplierWebController::class);
 Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking');
 Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
 Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
