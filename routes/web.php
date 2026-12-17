<?php

use App\Http\Controllers\{AuthController, IngredientController, MenuController, ProductionController, PurchaseController, SaleController};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'show'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::redirect('/', '/menus');

    Route::resource('ingredients', IngredientController::class)->only('index', 'store');
    Route::resource('purchases', PurchaseController::class)->only('index', 'store', 'destroy');
    Route::resource('productions', ProductionController::class)->only('index', 'store', 'destroy');
    Route::resource('menus', MenuController::class)->only('index', 'store', 'show', 'update');
    Route::post('/menus/{menu}/items', [MenuController::class, 'addItem']);
    Route::delete('/menus/{menu}/items/{item}', [MenuController::class, 'removeItem']);
    Route::resource('sales', SaleController::class)->only('index', 'store', 'destroy');
});