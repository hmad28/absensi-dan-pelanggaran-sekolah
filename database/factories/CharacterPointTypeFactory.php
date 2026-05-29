<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class CharacterPointTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => fake()->randomElement(['akhlak', 'ibadah', 'kedisiplinan', 'sosial', 'akademik']),
            'name' => fake()->sentence(3),
            'points' => fake()->numberBetween(1, 25),
            'status' => 'active',
            'sort_order' => fake()->numberBetween(1, 50),
        ];
    }
}
