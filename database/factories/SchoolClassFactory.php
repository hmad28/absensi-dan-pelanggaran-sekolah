<?php

namespace Database\Factories;

use App\Models\AcademicLevel;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolClassFactory extends Factory
{
    public function definition(): array
    {
        return [
            'academic_level_id' => AcademicLevel::factory(),
            'name' => fake()->randomElement(['A', 'B', 'C', 'Abu Bakar', 'Umar', 'Utsman']),
            'homeroom_teacher_id' => Teacher::factory(),
            'status' => 'active',
            'sort_order' => fake()->numberBetween(1, 12),
        ];
    }
}
