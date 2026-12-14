<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\SaleDetailController;
use App\Http\Controllers\Api\AuthController;

// Rutas publicas
Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:5,1');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:5,1');

// Rutas para usuarios autenticados
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Consulta de productos
    Route::apiResource('products', ProductController::class)
        ->only(['index', 'show']);

    // Rutas exclusivas del administrador
    Route::middleware('can:manage-store')->group(function () {

        Route::apiResource('users', UserController::class);

        Route::apiResource('products', ProductController::class)
            ->only(['store', 'update', 'destroy']);

        Route::apiResource('sales', SaleController::class);

        Route::apiResource('sale-details', SaleDetailController::class);
    });
});