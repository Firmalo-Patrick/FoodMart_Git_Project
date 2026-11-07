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
            'type' => 'food',

            'id' => $this->id,

            // The food's own fields
            'attributes' => [
                'food' => $this->food_name,

                // Shown on the detail page only
                // Hidden on list endpoints
                'description' => $this->when(
                    ! $request->routeIs([
                        'foods.index',
                        'users.foods.index',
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

                    // Link to the author's endpoint
                    'links' => [
                        'self' => route(
                            'authors.show',
                            ['author' => $this->user_id]
                        ),
                    ],
                ],
            ],

            // Include author only when relationship is loaded
            'includes' => [
                'author' => new UserResource(
                    $this->whenLoaded('author')
                ),
            ],

            // Link to this food
            'links' => [
                'self' => route(
                    'foods.show',
                    ['food' => $this->id]
                ),
            ],
        ];
    }
}
