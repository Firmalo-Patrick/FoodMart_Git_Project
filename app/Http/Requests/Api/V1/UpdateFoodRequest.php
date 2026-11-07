<?php

namespace App\Http\Requests\Api\V1;

/**
 * Validates the body of PATCH /foods/{food}:
 * only the fields sent are checked.
 */
class UpdateFoodRequest extends BaseFoodRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for updating a food.
     * "sometimes" means:
     * validate the field only when it was sent.
     */
    public function rules(): array
    {
        return [
            'data.attributes.food' =>
                'sometimes|string',

            'data.attributes.description' =>
                'sometimes|string',

            'data.attributes.status' =>
                'sometimes|string|in:A,C,H,X',

            'data.relationships.user.data.id' =>
                'sometimes|integer|exists:users,id',
        ];
    }
}
