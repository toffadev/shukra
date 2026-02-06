<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Category>
 */
class CategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->sentence(),
            'slug' => $this->faker->unique()->slug(),
            'numero' => $this->faker->optional()->numberBetween(1, 100),
            'autre' => $this->faker->optional()->sentence(),
            'description' => $this->faker->paragraph(),
            'short' => $this->faker->optional()->text(100),
            'price' => $this->faker->randomFloat(2, 0, 5000),
        ];
    }
}
