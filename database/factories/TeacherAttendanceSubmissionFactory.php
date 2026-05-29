<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherAttendanceSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'date' => today(),
            'submitted_by' => User::factory(),
            'submitted_at' => now(),
        ];
    }
}
