<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FoodController;
use App\Http\Controllers\Api\V1\AuthorsController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: requires a valid JWT token
Route::middleware('auth:api')->group(function () {

    // Authentication routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Products: list and show
    // GET /api/v1/products
    // GET /api/v1/products/{product}
    Route::apiResource('products', FoodController::class)
        ->only(['index', 'show']);

    // Authors: list and show
    // GET /api/v1/authors
    // GET /api/v1/authors/{author}
    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

});