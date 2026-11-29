<?php

namespace Database\Factories;

use App\Models\GameLevel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameLevel>
 */
class GameLevelFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mode' => 'kuis',
            'level_number' => fake()->numberBetween(1, 6),
            'time_limit_seconds' => 180,
            'minimum_points_to_unlock' => 30,
        ];
    }
}
