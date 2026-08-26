<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'amount' => fake()->randomFloat(2, 5000, 150000),
            'method' => fake()->randomElement(['cash', 'mobile_money', 'card']),
            'reference' => fake()->unique()->both('A-Z', '0-9'),
            'status' => fake()->randomElement(['pending', 'confirmed', 'cancelled']),
            'paid_at' => fake()->optional(0.8)->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function confirmed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'confirmed',
            'paid_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'pending',
            'paid_at' => null,
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'method' => 'cash',
        ]);
    }

    public function mobileMoney(): static
    {
        return $this->state(fn (array $attributes) => [
            'method' => 'mobile_money',
        ]);
    }
}
