<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PaymentGateway>
 */
class PaymentGatewayFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(2, true),
            'class_name' => 'App\\PaymentGateways\\Gateways\\' . fake()->word() . 'Gateway',
            'is_active' => true,
            'config' => [
                'api_key' => fake()->uuid(),
                'api_secret' => fake()->uuid(),
            ],
            'description' => fake()->sentence(),
        ];
    }

    /**
     * Indicate that the gateway is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
