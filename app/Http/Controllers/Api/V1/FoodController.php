<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Filters\V1\FoodFilter;
use App\Http\Requests\Api\V1\StoreFoodRequest;

class FoodController extends APIController
{
    /**
     * GET /api/v1/foods
     *
     * Returns a paginated list of foods.
     * Each food is transformed by FoodResource.
     */
    public function index(FoodFilter $filters)
    {
        // Apply filters from the URL
        // Example: ?status=A, ?food=*chicken*, ?include=author
        return FoodResource::collection(
            Food::filter($filters)->paginate()
        );
    }

    /**
     * DELETE /api/v1/foods/{food}
     *
     * Deletes the food.
     */
    public function destroy(Food $food)
    {
        $food->delete();

        return $this->ok('Food successfully deleted.');
    }

    /**
     * GET /api/v1/foods/{food}
     *
     * Returns one food.
     */
    public function show(Food $food)
    {
        // Load the author relationship
        $food->load('author');

        return new FoodResource($food);
    }

    /**
     * POST /api/v1/foods
     *
     * Validates the request and creates a new food.
     */
    public function store(StoreFoodRequest $request)
    {
        // Convert JSON attributes into database columns
        $food = Food::create(
            $request->mappedAttributes()
        );

        return new FoodResource($food);
    }
}
