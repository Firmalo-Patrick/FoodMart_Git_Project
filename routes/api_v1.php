<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FoodController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserFoodsController;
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
    // GET /api/v1/foods
    // GET /api/v1/foods/{food}
    Route::apiResource('foods', FoodController::class)
        ->only(['index', 'show', 'store', 'destroy']);
        // PUT replaces the whole food (our own methid name: replace)
        Route::put('foods/{food}', [FoodController::class, 'replace']);
        // PATCH updates only the that were sent
        Route::patch('foods/{food}', [FoodController::class, 'update']);

    // Authors: list and show
    // GET /api/v1/authors
    // GET /api/v1/authors/{author}
    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

    // Foods of one user
    // GET /api/v1/users/{user}/foods
    Route::get(
        'users/{user}/foods',
        [UserFoodsController::class, 'index']
    )->name('users.foods.index');
});
