<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FoodController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserFoodsController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

// =====================================
// PUBLIC AUTHENTICATION ROUTES
// =====================================

Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// =====================================
// PROTECTED ROUTES
// Requires a valid JWT token
// =====================================

Route::middleware('auth:api')->group(function () {

    // =====================================
    // AUTHENTICATION
    // =====================================

    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // =====================================
    // USERS
    // GET    /api/v1/users
    // GET    /api/v1/users/{user}
    // POST   /api/v1/users
    // PUT    /api/v1/users/{user}
    // PATCH  /api/v1/users/{user}
    // DELETE /api/v1/users/{user}
    // =====================================

    Route::apiResource('users', UserController::class)
        ->except(['update']);

    Route::put('users/{user}', [UserController::class, 'replace']);
    Route::patch('users/{user}', [UserController::class, 'update']);

    // =====================================
    // FOODS
    // GET    /api/v1/foods
    // GET    /api/v1/foods/{food}
    // POST   /api/v1/foods
    // DELETE /api/v1/foods/{food}
    // PUT    /api/v1/foods/{food}
    // PATCH  /api/v1/foods/{food}
    // =====================================

    Route::apiResource('foods', FoodController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    Route::put('foods/{food}', [FoodController::class, 'replace']);
    Route::patch('foods/{food}', [FoodController::class, 'update']);

    // =====================================
    // AUTHORS
    // GET /api/v1/authors
    // GET /api/v1/authors/{author}
    // =====================================

    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

    // =====================================
    // USER FOODS
    // GET    /api/v1/users/{user}/foods
    // POST   /api/v1/users/{user}/foods
    // DELETE /api/v1/users/{user}/foods/{food}
    // PUT    /api/v1/users/{user}/foods/{food}
    // PATCH  /api/v1/users/{user}/foods/{food}
    // =====================================

    Route::apiResource('users.foods', UserFoodsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    Route::put(
        'users/{user}/foods/{food}',
        [UserFoodsController::class, 'replace']
    )->scopeBindings();

    Route::patch(
        'users/{user}/foods/{food}',
        [UserFoodsController::class, 'update']
    )->scopeBindings();

});
