<?php

namespace Database\Factories;

use App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Factories\Factory;

class SemesterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'academic_year_id' => AcademicYear::factory(),
            'name' => 'Ganjil',
            'starts_on' => '2026-07-01',
            'ends_on' => '2026-12-31',
            'is_active' => true,
        ];
    }
}
