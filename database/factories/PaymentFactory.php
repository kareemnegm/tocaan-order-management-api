<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_id' => 'PAY_' . fake()->unique()->uuid(),
            'order_id' => Order::factory(),
            'payment_gateway_id' => PaymentGateway::factory(),
            'payment_method' => fake()->randomElement(['credit_card', 'paypal', 'stripe']),
            'amount' => fake()->randomFloat(2, 10, 1000),
            'status' => PaymentStatus::PENDING,
            'metadata' => [
                'gateway' => fake()->word(),
                'processing_time' => now()->toDateTimeString(),
            ],
        ];
    }

    /**
     * Indicate that the payment is successful.
     */
    public function successful(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::SUCCESSFUL,
        ]);
    }

    /**
     * Indicate that the payment failed.
     */
    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => PaymentStatus::FAILED,
        ]);
    }
}
