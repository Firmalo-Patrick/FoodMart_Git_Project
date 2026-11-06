<?php

namespace Database\Factories;

use App\Models\Food;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Food>
 */
class FoodFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Name of the food
            'food_name' => fake()->words(3, true),

            // Description of the food
            'description' => fake()->paragraph(),

            // Status code: A, C, H, or X
            'status' => fake()->randomElement(['A', 'C', 'H', 'X']),

            // User who created the food
            'user_id' => User::factory(),
        ];
    }
}
