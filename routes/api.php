<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Food;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// TEMPORARY: Add a route to get all food items
Route::get('/products', function () {
    return Food::all();
});