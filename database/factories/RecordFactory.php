<?php

namespace Database\Factories;

use App\Models\Record;
use Illuminate\Database\Eloquent\Factories\Factory;

class RecordFactory extends Factory
{
    protected $model = Record::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'description' => fake()->sentence(10),
            'value' => fake()->randomFloat(2, 10, 5000),
            'status' => fake()->randomElement(Record::STATUSES),
        ];
    }
}
