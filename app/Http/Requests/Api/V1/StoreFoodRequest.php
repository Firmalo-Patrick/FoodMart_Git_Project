<?php

namespace App\Http\Requests\Api\V1;

class StoreFoodRequest extends BaseFoodRequest
{
    /**
     * Who may send this request is decided later by FoodPolicy,
     * so this class always allows it.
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
        // Where the author ID comes from:
        // the body on /foods,
        // or the URL (merged into "user" below) on /users/{user}/foods.
        $userIdAttr = $this->routeIs('foods.store')
            ? 'data.relationships.user.data.id'
            : 'user';

        return [
            'data' => 'required|array',
            'data.attributes' => 'required|array',
            'data.attributes.food' => 'required|string',
            'data.attributes.description' => 'required|string',
            'data.attributes.status' => 'required|string|in:A,C,H,X',
            $userIdAttr => 'required|integer|exists:users,id',
        ];
    }

    /**
     * Runs before validation.
     * On /users/{user}/foods the author ID is in the URL,
     * so we copy it into a "user" field that the rules above can validate.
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
