<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Food;
use App\Http\Resources\V1\FoodResource;
use App\Http\Requests\Api\V1\StoreFoodRequest;
use App\Http\Requests\Api\V1\ReplaceFoodRequest;

/**
 * Creates, deletes, and replaces food resources,
 * but only if the policy allows this user to do so.
 */
class FoodController extends APIController
{
    /**
     * POST /api/v1/foods
     *
     * Creates a food, but only if the policy allows it.
     */
    public function store(StoreFoodRequest $request)
    {
        // Ask FoodPolicy::store()
        // Checks the ability stored in the token.
        if ($this->isAble('store', Food::class)) {

            return new FoodResource(
                Food::create($request->mappedAttributes())
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * DELETE /api/v1/foods/{food}
     *
     * Deletes the food, but only if the policy allows it.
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
     *
     * Replaces the whole food, but only if the policy allows it.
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