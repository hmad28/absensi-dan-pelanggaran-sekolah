<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherFactory extends Factory
{
    public function definition(): array
    {
        return [
            'nip' => fake()->unique()->numerify('19##############'),
            'full_name' => fake()->name(),
            'position' => fake()->randomElement(['Guru Kelas', 'Guru PAI', 'BK', 'Kepala Sekolah']),
            'phone' => fake()->phoneNumber(),
            'status' => 'active',
            'can_input_teacher_attendance' => false,
        ];
    }
}
