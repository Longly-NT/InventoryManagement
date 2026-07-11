<?php
use App\Http\Controllers\WebAuthController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\SupplierWebController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [WebAuthController::class, 'show'])->name('login');
Route::post('/login', [WebAuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [WebAuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
 Route::get('/', [InventoryController::class, 'dashboard'])->name('dashboard');
 Route::resource('products', InventoryController::class)->except(['show']);
 Route::get('/stock', [InventoryController::class, 'stock'])->name('stock.index');
 Route::post('/stock/in', [InventoryController::class, 'stockIn'])->name('stock.in');
 Route::post('/stock/out', [InventoryController::class, 'stockOut'])->name('stock.out');
 Route::resource('suppliers', SupplierWebController::class)->except(['show']);
 Route::get('/tracking', [InventoryController::class, 'tracking'])->name('tracking');
 Route::get('/settings', [InventoryController::class, 'settings'])->name('settings');
 Route::put('/settings', [InventoryController::class, 'updateSettings'])->name('settings.update');
});
