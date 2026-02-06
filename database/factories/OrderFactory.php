<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\Order::class;

    public function definition(): array
    {
        return [
            'user_id' => User::inRandomOrder()->first()->id, // Utilisateur aléatoire
            'total_amount' => $this->faker->randomFloat(2, 10, 1000), // Montant total entre 10 et 1000
            'status' => $this->faker->randomElement(['pending', 'completed', 'canceled']),
        ];
    }
}
