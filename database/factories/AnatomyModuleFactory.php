<?php

namespace Database\Factories;

use App\Models\AnatomyModule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnatomyModule>
 */
class AnatomyModuleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->words(3, true),
            'slug' => fake()->unique()->slug(),
            'description' => fake()->paragraph(),
            'model_path' => 'anatomy-models/model.glb',
            'hotspots' => [
                [
                    'title' => fake()->word(),
                    'latin_name' => fake()->word(),
                    'description' => fake()->sentence(),
                    'function' => fake()->sentence(),
                    'fact' => fake()->sentence(),
                    'position_x' => 0,
                    'position_y' => 1,
                    'position_z' => 0,
                ],
            ],
            'is_published' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => true,
        ]);
    }
}
