<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\FoodController;
use App\Http\Controllers\Api\V1\AuthorsController;
use App\Http\Controllers\Api\V1\UserFoodsController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

// Public routes: no token needed
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes: requires a valid JWT token
Route::middleware('auth:api')->group(function () {

        // Users: list, show, create, update, replace, and delete
    // GET    /api/v1/users
    // GET    /api/v1/users/{user}
    // POST   /api/v1/users
    // PUT    /api/v1/users/{user}
    // PATCH  /api/v1/users/{user}
    // DELETE /api/v1/users/{user}

    Route::apiResource('users', UserController::class);
    
    // Authentication routes
    Route::prefix('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });

    // Foods: list, show, create, and delete
    // GET    /api/v1/foods
    // GET    /api/v1/foods/{food}
    // POST   /api/v1/foods
    // DELETE /api/v1/foods/{food}
    Route::apiResource('foods', FoodController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    // PUT replaces the whole food
    Route::put(
        'foods/{food}',
        [FoodController::class, 'replace']
    );

    // PATCH updates only the fields sent
    Route::patch(
        'foods/{food}',
        [FoodController::class, 'update']
    );

    // Authors: list and show
    // GET /api/v1/authors
    // GET /api/v1/authors/{author}
    Route::apiResource('authors', AuthorsController::class)
        ->only(['index', 'show']);

    // Foods belonging to one user
    // GET    /api/v1/users/{user}/foods
    // POST   /api/v1/users/{user}/foods
    // DELETE /api/v1/users/{user}/foods/{food}
    Route::apiResource('users.foods', UserFoodsController::class)
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    // PUT replaces the whole food belonging to the specified user
    Route::put(
        'users/{user}/foods/{food}',
        [UserFoodsController::class, 'replace']
    )->scopeBindings();

    // PATCH updates the food belonging to the specified user
    Route::patch(
        'users/{user}/foods/{food}',
        [UserFoodsController::class, 'update']
    )->scopeBindings();

});
