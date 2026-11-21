<?php

namespace Database\Factories;

use App\Models\GameLevel;
use App\Models\GameQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameQuestion>
 */
class GameQuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_level_id' => GameLevel::factory(),
            'position' => fake()->numberBetween(1, 5),
            'prompt' => fake()->sentence(),
            'option_a' => fake()->word(),
            'option_b' => fake()->word(),
            'option_c' => fake()->word(),
            'option_d' => fake()->word(),
            'answer' => 'a',
        ];
    }
}
