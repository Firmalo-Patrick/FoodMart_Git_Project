<?php

namespace App\Policies\V1;

use App\Models\Food;
use App\Models\User;
use App\Permissions\V1\Abilities;

/**
 * Authorization rules for foods.
 * Each method returns true (allowed) or false (denied).
 *
 * The rules read the abilities stored in the user's JWT.
 */
class FoodPolicy
{
    /**
     * May this user create a food?
     * Needs the broad or the "own" create ability.
     */
    public function store(User $user): bool
    {
        return $user->tokenCan(Abilities::CreateFood)
            || $user->tokenCan(Abilities::CreateOwnFood);
    }

    /**
     * May this user update this food (PATCH)?
     */
    public function update(User $user, Food $food): bool
    {
        // Broad ability: any food
        if ($user->tokenCan(Abilities::UpdateFood)) {
            return true;
        }

        // Own ability: only a food the user owns
        if ($user->tokenCan(Abilities::UpdateOwnFood)) {
            return $user->id === $food->user_id;
        }

        return false;
    }

    /**
     * May this user replace this food (PUT)?
     * Managers only.
     */
    public function replace(User $user, Food $food): bool
    {
        return $user->tokenCan(Abilities::ReplaceFood);
    }

    /**
     * May this user delete this food?
     */
    public function delete(User $user, Food $food): bool
    {
        // Broad ability: any food
        if ($user->tokenCan(Abilities::DeleteFood)) {
            return true;
        }

        // Own ability: only a food the user owns
        if ($user->tokenCan(Abilities::DeleteOwnFood)) {
            return $user->id === $food->user_id;
        }

        return false;
    }
}
