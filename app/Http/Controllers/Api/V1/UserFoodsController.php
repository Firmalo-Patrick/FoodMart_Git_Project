<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\FoodFilter;
use App\Http\Resources\V1\FoodResource;
use App\Models\Food;
use App\Models\User;
use App\Http\Requests\Api\V1\ReplaceFoodRequest;
use App\Http\Requests\Api\V1\StoreFoodRequest;
use App\Http\Requests\Api\V1\UpdateFoodRequest;

/**
 * Foods that belong to one user:
 * /api/v1/users/{user}/foods
 */
class UserFoodsController extends APIController
{
    /**
     * GET /api/v1/users/{user}/foods
     *
     * Lists only this user's foods.
     * All FoodFilter parameters work here too.
     */
    public function index(User $user, FoodFilter $filters)
    {
        return FoodResource::collection(
            Food::where('user_id', $user->id)
                ->filter($filters)
                ->paginate()
        );
    }

    /**
     * POST /api/v1/users/{user}/foods
     *
     * Creates a food for the user named in the URL.
     */
    public function store(StoreFoodRequest $request, User $user)
    {
        if ($this->isAble('store', Food::class)) {

            // ['user' => 'user_id'] turns the ID taken from the URL
            // into the user_id column.
            return new FoodResource(
                Food::create(
                    $request->mappedAttributes(['user' => 'user_id'])
                )
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create that resource.'
        );
    }

    /**
     * PUT /api/v1/users/{user}/foods/{food}
     *
     * Replaces the whole food (managers only).
     */
    public function replace(
        ReplaceFoodRequest $request,
        User $user,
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

    /**
     * PATCH /api/v1/users/{user}/foods/{food}
     *
     * Updates only the fields that were sent.
     */
    public function update(
        UpdateFoodRequest $request,
        User $user,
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
     * DELETE /api/v1/users/{user}/foods/{food}
     *
     * Deletes the food.
     * Scoped binding returns 404 if it is not this user's food.
     */
    public function destroy(User $user, Food $food)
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
}
