<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;
use App\Models\Category;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = \App\Models\OrderItem::class;

    public function definition(): array
    {
        return [
            'order_id' => Order::inRandomOrder()->first()->id, // Assurez-vous que des commandes existent
            'category_id' => Category::inRandomOrder()->first()->id, // Assurez-vous que des catégories existent
            'quantity' => $this->faker->numberBetween(1, 10), // Quantité entre 1 et 10
            'price' => $this->faker->randomFloat(2, 5, 500), // Prix entre 5 et 500
        ];
    }
}
