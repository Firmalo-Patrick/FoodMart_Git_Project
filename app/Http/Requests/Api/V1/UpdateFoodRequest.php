<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;

class UpdateFoodRequest extends BaseFoodRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a food (deny by default).
     * Null-safe so Scribe can read the rules while no user i slogged in.
     */
    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'sometimes|array',

            'data.attributes.food_name' =>
                'sometimes|string',

            'data.attributes.description' =>
                'sometimes|string',

            'data.attributes.status' =>
                'sometimes|string|in:A,C,H,X',

            // Regular users cannot change the food author.
            'data.relationships.user.data.id' => 'prohibited',
        ];

        $user = $this->user();

        // Managers may change the food author.
        if ($this->user()?->tokenCan(Abilities::UpdateFood)) {
            $rules['data.relationships.user.data.id'] =
                'sometimes|integer|exists:users,id';
        }

        return $rules;
    }
}
