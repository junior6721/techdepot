<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\Client;
use App\Models\Device;
use App\Models\User;
use App\Enums\DepositStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepositFactory extends Factory
{
    protected $model = Deposit::class;

    public function definition(): array
    {
        $year = $this->faker->year();
        $num = $this->faker->unique()->numberBetween(1, 99999);
        $statuses = array_column(DepositStatus::cases(), 'value');

        return [
            'user_id' => User::factory(),
            'client_id' => Client::factory(),
            'device_id' => Device::factory(),
            'depot_number' => sprintf('DEP-%s-%05d', $year, $num),
            'status' => $this->faker->randomElement($statuses),
            'date_reception' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'etat_reception' => $this->faker->optional()->words(3, true),
            'probleme_declare' => $this->faker->sentence(),
            'accessoires' => $this->faker->optional()->randomElements(['Chargeur', 'Cable USB', 'Etui'], 2),
            'diagnostic_notes' => $this->faker->optional()->sentence(),
            'repair_notes' => $this->faker->optional()->sentence(),
            'estimated_cost' => $this->faker->optional(0.7)->numberBetween(5000, 150000),
            'final_cost' => $this->faker->optional(0.5)->numberBetween(5000, 150000),
            'payment_status' => $this->faker->randomElement(['unpaid', 'partial', 'paid']),
            'quotation_status' => $this->faker->randomElement(['pending', 'accepted', 'refused']),
        ];
    }
}
