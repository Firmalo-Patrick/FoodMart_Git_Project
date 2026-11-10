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
            $userIdAttr => $userRule . '|in:' . ($user?->id ?? 0),
        ];

        // Managers can create food for other users.
        if ($user?->tokenCan(Abilities::CreateFood)) {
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
            $user = $this->route('user');

            if ($user) {
                $this->merge([
                    'user' => $user->getKey(),
                ]);
            }
        }
    }

    /**
     * Descriptions and examples that Scribe shows in the documentation.
     */
    public function bodyParameters(): array
    {
        $documentation = [
            'data.attributes.food_name' => [
                'description' => 'The food name.',
                'example' => 'Chicken Adobo',
            ],

            'data.attributes.description' => [
                'description' => 'The food description.',
                'example' => 'Filipino chicken dish.',
            ],

            'data.attributes.status' => [
                'description' => 'The food status: A, C, H or X.',
                'example' => 'A',
            ],
        ];

        // User ID is sent in the body for /foods.
        if ($this->routeIs('foods.store')) {
            $documentation['data.relationships.user.data.id'] = [
                'description' => 'The ID of the user assigned to the food.',
                'example' => 1,
            ];
        } else {
            $documentation['user'] = [
                'description' => 'The user ID assigned through the route.',
                'example' => 1,
            ];
        }

        return $documentation;
    }
}
