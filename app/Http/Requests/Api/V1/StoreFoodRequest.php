<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class StoreFoodRequest extends BaseFoodRequest
{
    /**
     * Authorization is handled by FoodPolicy.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating food.
     */
    public function rules(): array
    {
        $userIdAttr = $this->routeIs('foods.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $user = $this->user();

        $userRule = 'required|integer|exists:users,id';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',

            'data.attributes.food_name' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',

            // Regular users can only create food for themselves.
            $userIdAttr => $userRule . '|in:' . $user->id,
        ];

        // Managers can create food for other users.
        if ($user->tokenCan(Abilities::CreateFood)) {
            $rules[$userIdAttr] = $userRule;
        }

        return $rules;
    }

    /**
     * Prepare request data before validation.
     */
    protected function prepareForValidation(): void
    {
        if ($this->routeIs('users.foods.store')) {
            $this->merge([
                'user' => $this->route('user')->getKey(),
            ]);
        }
    }
}
