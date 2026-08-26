<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\DevicePhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

class DevicePhotoFactory extends Factory
{
    protected $model = DevicePhoto::class;

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'file_path' => 'photos/' . fake()->uuid() . '.jpg',
            'type' => fake()->randomElement(['reception', 'repair', 'other']),
            'caption' => fake()->optional(0.6)->sentence(),
        ];
    }

    public function reception(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'reception',
            'caption' => 'Photo de reception',
        ]);
    }

    public function repair(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'repair',
            'caption' => 'Photo pendant la reparation',
        ]);
    }

    public function other(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'other',
        ]);
    }
}
