<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ViolationTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['ringan', 'sedang', 'berat']),
            'name' => fake()->sentence(3),
            'points' => fake()->numberBetween(1, 100),
            'status' => 'active',
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
