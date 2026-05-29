<?php

namespace Database\Factories;

use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

class SchoolSettingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'school_name' => 'SDIT Cahaya Sunnah',
            'npsn' => '12345678',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '021-123456',
            'email' => 'info@cahayasunnah.local',
            'website' => null,
            'principal_name' => 'Kepala Sekolah',
            'principal_nip' => null,
            'active_semester_id' => Semester::factory(),
        ];
    }
}
