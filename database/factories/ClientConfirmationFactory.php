<?php

namespace Database\Factories;

use App\Models\ClientConfirmation;
use App\Models\Deposit;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientConfirmationFactory extends Factory
{
    protected $model = ClientConfirmation::class;

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'confirmed_at' => now(),
            'notes' => fake()->optional(0.5)->sentence(),
        ];
    }

    public function withNotes(): static
    {
        return $this->state(fn (array $attributes) => [
            'notes' => fake()->sentence(),
        ]);
    }

    public function withoutNotes(): static
    {
        return $this->state(fn (array $attributes) => [
            'notes' => null,
        ]);
    }
}
