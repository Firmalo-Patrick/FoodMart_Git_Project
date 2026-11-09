<?php

namespace App\Http\Requests\Api\V1;

use App\Policies\V1\Abilities;

class StoreFoodRequest extends BaseFoodRequest
{
    /**
     * Who may send this request is decided by FoodPolicy.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating a food.
     */
    public function rules(): array
    {
        $userIdAttr = $this->routeIs('foods.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.food' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            $userIdAttr => 'required|integer|exists:users,id',
        ];

        $user = $this->user();

        if ($user && $user->tokenCan(Abilities::CreateOwnFood)) {
            $rules[$userIdAttr] .= '|in:' . $user->id;
        }

        return $rules;
    }

    /**
     * Runs before validation.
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
