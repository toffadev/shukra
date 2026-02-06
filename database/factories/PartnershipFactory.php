<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Partnership>
 */
class PartnershipFactory extends Factory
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
            'description' => $this->faker->paragraph(),
            'link' => $this->faker->sentence(),
            'image' => $this->faker->imageUrl(640, 480, 'partnerships', true, 'partnership'),
            'contact_info' => $this->faker->sentence(),

        ];
    }
}
