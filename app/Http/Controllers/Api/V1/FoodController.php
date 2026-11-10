<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Requests\Api\V1\StoreFoodRequest;
use App\Http\Requests\Api\V1\UpdateFoodRequest;
use App\Http\Requests\Api\V1\ReplaceFoodRequest;

/**
 * Creates, updates, deletes, and replaces food resources.
 */
class FoodController extends APIController
{
    /**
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
