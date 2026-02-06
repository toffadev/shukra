<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Order;
use App\Models\Donation;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_id' => Order::factory(),
            'donation_id' => Donation::factory(),
            'method_type' => $this->faker->randomElement(['card', 'paypal', 'bank_transfer', 'mobile_payment']),
            'details' => $this->faker->text,
            'amount' => $this->faker->randomFloat(2, 0, 1000),
            'status' => $this->faker->randomElement(['pending', 'completed', 'failed']),
            'numero' => $this->faker->optional()->numberBetween(1000, 9999),
            'autre' => $this->faker->optional()->word,
        ];
    }
}
