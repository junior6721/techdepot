<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\DeviceCondition;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceConditionFactory extends Factory
{
    protected $model = DeviceCondition::class;

    private const CONDITIONS = ['Bon', 'Moyen', 'Mauvais'];

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'ecran' => fake()->randomElement(self::CONDITIONS),
            'coque' => fake()->randomElement(self::CONDITIONS),
            'arriere' => fake()->randomElement(self::CONDITIONS),
            'dessous' => fake()->randomElement(self::CONDITIONS),
            'boutons' => fake()->randomElement(self::CONDITIONS),
            'port_charge' => fake()->randomElement(self::CONDITIONS),
            'battery_level' => fake()->randomElement([
                '10%', '25%', '35%', '50%', '65%', '75%', '85%', '90%', '100%',
            ]),
            'system_password' => fake()->optional(0.4)->both('a-z', '0-9'),
            'other_notes' => fake()->optional(0.3)->sentence(),
        ];
    }

    public function good(): static
    {
        return $this->state(fn (array $attributes) => [
            'ecran' => 'Bon',
            'coque' => 'Bon',
            'arriere' => 'Bon',
            'dessous' => 'Bon',
            'boutons' => 'Bon',
            'port_charge' => 'Bon',
            'battery_level' => '85%',
        ]);
    }

    public function damaged(): static
    {
        return $this->state(fn (array $attributes) => [
            'ecran' => 'Mauvais',
            'coque' => 'Mauvais',
            'arriere' => 'Mauvais',
            'dessous' => 'Moyen',
            'boutons' => 'Mauvais',
            'port_charge' => 'Mauvais',
            'battery_level' => '25%',
        ]);
    }
}
