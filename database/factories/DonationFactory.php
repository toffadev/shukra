<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Donation>
 */
class DonationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Donation::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount' => $this->faker->optional()->randomFloat(2, 1, 1000), // Montant du don
            'anonymous' => $this->faker->boolean(),
            'message' => $this->faker->optional()->text(),
        ];
    }

    public function withCategories($count = 1): static
    {
        return $this->hasAttached(Category::factory()->count($count));
    }
}
