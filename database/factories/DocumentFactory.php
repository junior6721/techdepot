<?php

namespace Database\Factories;

use App\Models\Deposit;
use App\Models\Document;
use Illuminate\Database\Eloquent\Factories\Factory;

class DocumentFactory extends Factory
{
    protected $model = Document::class;

    private const FILE_TYPES = ['pdf', 'jpg', 'png'];

    public function definition(): array
    {
        $fileType = fake()->randomElement(self::FILE_TYPES);

        return [
            'deposit_id' => Deposit::factory(),
            'file_path' => 'documents/' . fake()->uuid() . ".{$fileType}",
            'file_type' => $fileType,
            'file_name' => fake()->words(2, true) . ".{$fileType}",
        ];
    }

    public function pdf(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_type' => 'pdf',
            'file_name' => fake()->words(2, true) . '.pdf',
        ]);
    }

    public function jpg(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_type' => 'jpg',
            'file_name' => fake()->words(2, true) . '.jpg',
        ]);
    }

    public function png(): static
    {
        return $this->state(fn (array $attributes) => [
            'file_type' => 'png',
            'file_name' => fake()->words(2, true) . '.png',
        ]);
    }
}
