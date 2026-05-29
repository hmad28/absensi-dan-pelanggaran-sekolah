<?php

namespace Database\Factories;

use App\Models\CharacterPointType;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentCharacterPointFactory extends Factory
{
    public function definition(): array
    {
        $type = CharacterPointType::factory()->create();

        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'character_point_type_id' => $type->id,
            'semester_id' => Semester::factory(),
            'date' => today(),
            'category_snapshot' => $type->category,
            'points_snapshot' => $type->points,
            'note' => fake()->sentence(),
            'recorded_by' => User::factory(),
        ];
    }
}
