<?php

namespace Database\Factories;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceClassSubmissionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'class_id' => SchoolClass::factory(),
            'date' => today(),
            'submitted_by' => User::factory(),
            'submitted_at' => now(),
        ];
    }
}
