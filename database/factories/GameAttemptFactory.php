<?php

namespace Database\Factories;

use App\Models\GameAttempt;
use App\Models\GameLevel;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<GameAttempt>
 */
class GameAttemptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'player_token' => (string) Str::uuid(),
            'username' => fake()->userName(),
            'avatar' => 'avatar_1',
            'game_level_id' => GameLevel::factory(),
            'time_limit_seconds' => 180,
            'questions_snapshot' => [],
            'answers' => [],
            'results' => [],
            'started_at' => now(),
            'completed_at' => now(),
            'duration_seconds' => 30,
            'points' => 0,
            'correct_count' => 0,
            'wrong_count' => 0,
            'unanswered_count' => 0,
        ];
    }
}
