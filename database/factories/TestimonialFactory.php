<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'author' => $this->faker->sentence(),
            'beneficiary' => $this->faker->sentence(),
            'short' => $this->faker->paragraph(),
            'content' => $this->faker->paragraph(),
            'image' => $this->faker->optional()->imageUrl(640, 480, 'testimonials', true, 'testimonial'),
        ];
    }
}
