<?php

namespace Database\Factories;

use App\Enums\DepositStatus;
use App\Models\Deposit;
use App\Models\StatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatusHistoryFactory extends Factory
{
    protected $model = StatusHistory::class;

    public function definition(): array
    {
        $allStatuses = DepositStatus::cases();

        return [
            'deposit_id' => Deposit::factory(),
            'from_status' => fake()->optional(0.3)->randomElement($allStatuses),
            'to_status' => fake()->randomElement($allStatuses),
            'notes' => fake()->optional(0.5)->sentence(),
            'changed_by' => User::factory(),
        ];
    }

    public function initial(): static
    {
        return $this->state(fn (array $attributes) => [
            'from_status' => null,
            'to_status' => DepositStatus::DEPOSE,
            'notes' => 'Dépôt initial du appareil',
        ]);
    }
}
