<?php

namespace Database\Factories;

use App\Models\AttendanceStatus;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherAttendanceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'teacher_id' => Teacher::factory(),
            'attendance_status_id' => AttendanceStatus::factory(),
            'date' => today(),
            'note' => null,
            'submitted_by' => User::factory(),
            'corrected_by' => null,
            'corrected_at' => null,
        ];
    }
}
