<?php

namespace Database\Factories;

use App\Models\Device;
use Illuminate\Database\Eloquent\Factories\Factory;

class DeviceFactory extends Factory
{
    protected $model = Device::class;

    private const BRAND_MODELS = [
        'Samsung' => ['Galaxy S24', 'Galaxy S23', 'Galaxy A54', 'Galaxy Tab S9', 'Galaxy Z Flip5'],
        'Apple' => ['iPhone 15', 'iPhone 14 Pro', 'iPhone 13', 'iPad Air', 'MacBook Air M2'],
        'HP' => ['EliteBook 840', 'Pavilion 15', 'ProBook 450', 'Spectre x360', 'Omen 16'],
        'Dell' => ['XPS 13', 'Latitude 5540', 'Inspiron 15', 'Vostro 3520', 'Precision 5680'],
        'Lenovo' => ['ThinkPad X1', 'IdeaPad 3', 'Legion 5', 'Yoga 9i', 'ThinkBook 14'],
        'Xiaomi' => ['Redmi Note 13', '14T', 'POCO X6', 'Pad 6', 'Mi 14'],
    ];

    public function definition(): array
    {
        $brand = fake()->randomElement(array_keys(self::BRAND_MODELS));

        return [
            'brand' => $brand,
            'model' => fake()->randomElement(self::BRAND_MODELS[$brand]),
            'type' => fake()->optional(0.7)->randomElement(['smartphone', 'laptop', 'tablet']),
            'serial' => fake()->optional(0.6)->both('A-Z', '0-9'),
            'imei' => fake()->optional(0.5)->numerify('###############'),
        ];
    }

    public function smartphone(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'smartphone',
        ]);
    }

    public function laptop(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'laptop',
        ]);
    }

    public function tablet(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'tablet',
        ]);
    }
}
