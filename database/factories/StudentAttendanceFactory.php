<?php

namespace Database\Factories;

use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentAttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'class_id' => SchoolClass::factory(),
            'attendance_status_id' => AttendanceStatus::factory(),
            'date' => today(),
            'note' => null,
            'submitted_by' => User::factory(),
            'corrected_by' => null,
            'corrected_at' => null,
        ];
    }
}
