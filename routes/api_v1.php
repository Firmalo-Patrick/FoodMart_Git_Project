<?php

use App\Http\Controllers\Api\V1\FoodController;
use Illuminate\Support\Facades\Route;

// GET /api/v1/products
// Returns all food records.
Route::apiResource('products', FoodController::class)
    ->only(['index']);
