<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Filters\V1\FoodFilter;
use App\Http\Resources\V1\FoodResource;
use App\Models\Food;
use App\Models\User;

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
        $foods = Food::where('user_id', $user->id)
            ->filter($filters)
            ->paginate(15);

        return FoodResource::collection($foods);
    }
}