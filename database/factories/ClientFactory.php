<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->optional(0.6)->safeEmail(),
            'address' => fake()->optional(0.7)->address(),
            'notes' => fake()->optional(0.3)->sentence(),
        ];
    }
}
