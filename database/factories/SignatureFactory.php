<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\Signature;
use Illuminate\Database\Eloquent\Factories\Factory;

class SignatureFactory extends Factory
{
    protected $model = Signature::class;

    public function definition(): array
    {
        return [
            'deposit_id' => Deposit::factory(),
            'image_path' => 'signatures/' . fake()->uuid() . '.png',
            'signed_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
