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
            // Renamed to camelCase for the client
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

                    // Link to the author's own endpoint
                    'links' => [
                        'self' => route(
                            'authors.show',
                            ['author' => $this->user_id]
                        ),
                    ],
                ],
            ],

            // The author object is included only when
            // the author relationship has been loaded
            'includes' => [
                'author' => new UserResource(
                    $this->whenLoaded('author')
                ),
            ],

            // Link to this product
            'links' => [
                'self' => route(
                    'products.show',
                    ['product' => $this->id]
                ),
            ],
        ];
    }
}