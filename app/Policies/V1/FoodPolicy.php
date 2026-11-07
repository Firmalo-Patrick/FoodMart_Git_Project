<?php

namespace App\Policies\V1;

use App\Models\Food;
use App\Models\User;

/**
 * Authorization rules for foods.
 * Each method returns true (allowed) or false (denied).
 */
class FoodPolicy
{
    /**
     * May this user update this food?
     * Only its owner may (for now).
     */
    public function update(User $user, Food $food): bool
    {
        return $user->id === $food->user_id;
    }
}
