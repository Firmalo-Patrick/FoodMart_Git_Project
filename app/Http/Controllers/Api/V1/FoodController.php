<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Filters\V1\FoodFilter;
use App\Http\Requests\Api\V1\StoreFoodRequest;
use App\Http\Requests\Api\V1\ReplaceFoodRequest;
use App\Http\Requests\Api\V1\UpdateFoodRequest;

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
     * PUT /api/v1/foods/{food}
     * Replaces the whole food: every field must be sent (see ReplaceFoodRequest).
     */
    public function replace(ReplaceFoodRequest $request, Food $food)
    {
        $food->update(
            $request->mappedAttributes());

        return new FoodResource($food);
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

    /**
     * PATCH /api/v1/foods/{food}
     * Updates only the fields that were sent, but only if the policy alloes it.
     */
    public function update(UpdateFoodRequest $request, Food $food)
    {
        // Ask FoodPolicy::update() (owner, or a user holding the broader ability)
        if ($this->isAble('update', $food)) {
            $food->update($request->mappedAttributes());

            return new FoodResource($food);
        }

        return $this->notAuthorized(
            'You are not authorized to update that resource.');
    }
}
