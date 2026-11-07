<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\UserResource;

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
                'product' => $this->food_name,

                // Shown on the detail page only:
                // hidden on the list endpoints
                'description' => $this->when(
                    ! $request->routeIs([
                        'products.index',
                        'users.products.index',
                    ]),
                    $this->description
                ),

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

            // Include author information only when requested
            'includes' => [
                'author' => $this->when(
                    $this->whenLoaded('author'),
                    fn () => new UserResource($this->author)
                ),
            ],

            // Link to this product
            'links' => [
                'self' => url('/api/v1/products/' . $this->id),
            ],

            // Link to the author's own endpoint
            'authorLink' => url('/api/v1/authors/' . $this->user_id),
        ];
    }
}
