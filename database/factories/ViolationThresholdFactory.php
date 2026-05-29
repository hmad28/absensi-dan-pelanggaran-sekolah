<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ViolationThresholdFactory extends Factory
{
    public function definition(): array
    {
        return [
            'points' => fake()->unique()->numberBetween(1, 150),
            'label' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'sort_order' => fake()->numberBetween(1, 10),
        ];
    }
}
