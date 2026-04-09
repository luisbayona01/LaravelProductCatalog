<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ExternalShowController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/refresh',[AuthController::class, 'refresh']);
    Route::apiResource('categories', CategoryController::class);
    Route::apiResource('products', controller: ProductController::class);
    Route::get('/categories-list', [CategoryController::class, 'listAll']);

    // External Shows Integration
    Route::prefix('external')->group(function () {
        Route::get('/shows', [ExternalShowController::class, 'index']);
        Route::post('/shows/save', [ExternalShowController::class, 'save']);
    });
});