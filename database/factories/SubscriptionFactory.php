<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $startsAt = fake()->dateTimeBetween('-6 months', 'now');

        return [
            'user_id' => User::factory(),
            'plan_name' => 'TechDepot Pro',
            'amount' => 2000,
            'currency' => 'XAF',
            'duration_days' => 365,
            'starts_at' => $startsAt,
            'ends_at' => (clone $startsAt)->modify('+365 days'),
            'status' => fake()->randomElement(['active', 'expired']),
            'fedapay_transaction_id' => fake()->optional(0.6)->uuid(),
            'fedapay_reference' => fake()->optional(0.6)->both('A-Z', '0-9'),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->addMonths(11),
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
            'starts_at' => now()->subYear(),
            'ends_at' => now()->subMonth(),
        ]);
    }

    public function expiringSoon(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
            'starts_at' => now()->subMonths(11),
            'ends_at' => now()->addDays(15),
        ]);
    }
}
