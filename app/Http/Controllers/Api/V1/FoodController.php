<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Food;
use App\Http\Resources\V1\FoodResource;

class FoodController extends Controller
{
    /**
     * GET /api/v1/products
     *
     * Returns a paginated list (15 per page). Each product is transformed by FoodResource.
     */
    public function index()
    {
        return FoodResource::collection(Food::paginate());
    }

    /**
     * GET /api/v1/foods/{product}
     */
    public function show(Food $food)
    {
        return new FoodResource($food);
    }
}
