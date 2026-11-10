<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\V1\FoodResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,

            // true for managers, false for everyone else
            'isManager' => $this->is_manager,

            'createdAt' => $this->created_at,
            'updatedAt' => $this->updated_at,

            // The foods array, present only when requested with ?include=foods
            'includes' => FoodResource::collection(
                $this->whenLoaded('foods')
            ),

            // Link to this user
            'links' => [
                'self' => route('authors.show', ['author' => $this->id]),
            ],
        ];
    }
}
