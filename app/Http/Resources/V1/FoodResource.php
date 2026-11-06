<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a Food model into the JSON structure our API returns.
 */
class FoodResource extends JsonResource
{
    /**
     * Build the array that becomes the JSON response.
     */
    public function toArray(Request $request): array
    {
        return [
            // What kind of object this is
            'type' => 'product',

            'id' => $this->id,

            // The product's own fields
            'attributes' => [
                'product' => $this->product,
                'description' => $this->description,
                'status' => $this->status,
                'createdAt' => $this->created_at,
                'updatedAt' => $this->updated_at,
            ],

            // Related objects
            'relationships' => [
                'author' => [
                    'data' => [
                        'type' => 'user',
                        'id' => $this->user_id,
                    ],
                ],
            ],

            // Link to this product
            'links' => [
            'self' => url('/api/v1/products/' . $this->id),
            ],
        ];
    }
}