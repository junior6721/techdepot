<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\SubscriptionPayment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionPaymentFactory extends Factory
{
    protected $model = SubscriptionPayment::class;

    public function definition(): array
    {
        return [
            'subscription_id' => Subscription::factory(),
            'user_id' => User::factory(),
            'provider' => fake()->randomElement(['fedapay', 'om', 'momo']),
            'status' => fake()->randomElement(['pending', 'approved', 'failed']),
            'transaction_id' => fake()->uuid(),
            'reference' => fake()->unique()->both('A-Z', '0-9'),
            'amount' => fake()->randomElement([2000, 5000, 10000]),
            'currency' => 'XAF',
            'payment_method' => fake()->randomElement(['mobile_money', 'card', 'bank_transfer']),
            'metadata' => null,
            'paid_at' => fake()->optional(0.7)->dateTimeBetween('-1 month', 'now'),
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'approved',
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

    public function failed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'failed',
            'paid_at' => null,
        ]);
    }
}
