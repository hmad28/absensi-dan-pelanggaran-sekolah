<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicLevelFactory extends Factory
{
    public function definition(): array
    {
        $numericValue = fake()->unique()->numberBetween(1, 12);

        return [
            'name' => "Kelas {$numericValue}",
            'numeric_value' => $numericValue,
        ];
    }
}
