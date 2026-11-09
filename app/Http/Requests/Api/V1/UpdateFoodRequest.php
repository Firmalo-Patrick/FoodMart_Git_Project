<?php

namespace App\Http\Requests\Api\V1;

use App\Policies\V1\Abilities;

class UpdateFoodRequest extends BaseFoodRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a food.
     */
    public function rules(): array
    {
        $rules = [
            'data' => 'required|array',
            'data.attributes' => 'sometimes|array',

            'data.attributes.food' =>
                'sometimes|string',

            'data.attributes.description' =>
                'sometimes|string',

            'data.attributes.status' =>
                'sometimes|string|in:A,C,H,X',

            'data.relationships.user.data.id' =>
                'sometimes|integer|exists:users,id',
        ];

        $user = $this->user();

        // Regular users cannot change the author.
        if ($user && $user->tokenCan(Abilities::UpdateOwnFood)) {
            $rules['data.relationships.user'] = 'prohibited';
        }

        return $rules;
    }
}
