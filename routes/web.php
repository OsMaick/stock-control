<?php
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;
Route::get('/', [InventoryController::class, 'index'])->name('inventory');
Route::post('/products', [InventoryController::class, 'store'])->name('products.store');
Route::put('/products/{product}', [InventoryController::class, 'update'])->name('products.update');
Route::post('/movements', [InventoryController::class, 'movement'])->name('movements.store');
