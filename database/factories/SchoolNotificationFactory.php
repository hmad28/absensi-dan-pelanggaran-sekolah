<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\SchoolNotification;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SchoolNotification>
 */
class SchoolNotificationFactory extends Factory
{
    protected $model = SchoolNotification::class;

    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(['attendance_absent', 'heavy_violation', 'violation_threshold', 'monthly_recap']),
            'title' => fake()->sentence(4),
            'message' => fake()->sentence(12),
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'target_role' => 'admin-sekolah',
            'target_user_id' => null,
            'read_at' => null,
            'created_by' => User::factory(),
        ];
    }
}
