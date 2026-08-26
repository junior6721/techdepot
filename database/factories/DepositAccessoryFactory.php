<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\DepositAccessory;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepositAccessoryFactory extends Factory
{
    protected $model = DepositAccessory::class;

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'name' => fake()->randomElement([
                'Chargeur', 'Cable USB', 'Etui', 'Protection ecran', 'Casque',
                'Coque', 'Souris', 'Clavier', 'Tapis de souris', 'Sac a dos',
            ]),
            'description' => fake()->optional(0.5)->sentence(),
        ];
    }

    public function charger(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Chargeur',
            'description' => 'Chargeur secteur type C',
        ]);
    }

    public function cable(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Cable USB',
            'description' => 'Cable de charge USB-C',
        ]);
    }

    public function caseCover(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Etui',
            'description' => 'Etui de protection souple',
        ]);
    }

    public function screenProtector(): static
    {
        return $this->state(fn (array $attributes) => [
            'name' => 'Protection ecran',
            'description' => 'Protection ecran en verre trempe',
        ]);
    }
}
