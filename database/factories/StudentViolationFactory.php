<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use App\Models\ViolationType;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentViolationFactory extends Factory
{
    public function definition(): array
    {
        $type = ViolationType::factory()->create();

        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'violation_type_id' => $type->id,
            'semester_id' => Semester::factory(),
            'date' => today(),
            'category_snapshot' => $type->category,
            'points_snapshot' => $type->points,
            'note' => fake()->sentence(),
            'evidence_path' => null,
            'status' => 'pending',
            'reported_by' => User::factory(),
            'validated_by' => null,
            'validated_at' => null,
            'rejection_reason' => null,
        ];
    }
}
