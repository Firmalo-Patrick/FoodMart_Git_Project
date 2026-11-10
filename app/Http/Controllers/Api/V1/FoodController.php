<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Requests\Api\V1\StoreFoodRequest;
use App\Http\Requests\Api\V1\UpdateFoodRequest;
use App\Http\Requests\Api\V1\ReplaceFoodRequest;

/**
 * @group Products
 * 
 * Creates, updates, deletes, and replaces food resources.
 */
class FoodController extends APIController
{
    /**
     * List products
     * 
     * Returns a paginated list of products. Supports filtering, sorting and including the author.
     * 
     * @queryParam status string Filter by status. Use a comma for several. Example: A,H
     * @queryParam product string filter by name. Use * as a wildcard. Example: *phone* 
     * @queryParam createdAt string A date, or a range as from, to. Example: 2026-01-01,2026-12-31
     * @queryParam sort string Sort by food, status, createdAt orupdatedAt. Prefix with - for descending.Example: -createdAt
     * @queryParam include string Include related data. Example: author
     * @queryParam page integer The page number. Example 1. 
     * POST /api/v1/foods
     */
    public function store(StoreFoodRequest $request)
    {
        if ($this->isAble('store', Food::class)) {

            $food = Food::create(
                $request->mappedAttributes()
            );

            return new FoodResource($food);
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * PATCH /api/v1/foods/{food}
     */
    public function update(
        UpdateFoodRequest $request,
        Food $food
    ) {
        if ($this->isAble('update', $food)) {

            $food->update(
                $request->mappedAttributes()
            );

            return new FoodResource($food);
        }

        return $this->notAuthorized(
            'You are not authorized to update that resource.'
        );
    }

    /**
     * DELETE /api/v1/foods/{food}
     */
    public function destroy(Food $food)
    {
        if ($this->isAble('delete', $food)) {

            $food->delete();

            return $this->ok(
                'Food successfully deleted'
            );
        }

        return $this->notAuthorized(
            'You are not authorized to delete that resource.'
        );
    }

    /**
     * PUT /api/v1/foods/{food}
     */
    public function replace(
        ReplaceFoodRequest $request,
        Food $food
    ) {
        if ($this->isAble('replace', $food)) {

            $food->update(
                $request->mappedAttributes()
            );

            return new FoodResource($food);
        }

        return $this->notAuthorized(
            'You are not authorized to replace that resource.'
        );
    }
}
