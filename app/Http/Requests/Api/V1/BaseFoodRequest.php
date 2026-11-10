<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Shared by every food request (store, replace, update).
 */
class BaseFoodRequest extends FormRequest
{
    /**
     * Converts JSON:API payload into database columns.
     * Only fields sent by the client are returned.
     */
    public function mappedAttributes(array $otherAttributes = []): array
    {
        $attributeMap = array_merge([
            'data.attributes.food_name' => 'food_name',
            'data.attributes.description' => 'description',
            'data.attributes.status' => 'status',
            'data.relationships.user.data.id' => 'user_id',
        ], $otherAttributes);

        $attributesToUpdate = [];

        foreach ($attributeMap as $key => $attribute) {
            if ($this->has($key)) {
                $attributesToUpdate[$attribute] = $this->input($key);
            }
        }

        return $attributesToUpdate;
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'data.attributes.status.in' =>
                'The data.attributes.status value is invalid. Please use A, C, H, or X.',
        ];
    }
}
