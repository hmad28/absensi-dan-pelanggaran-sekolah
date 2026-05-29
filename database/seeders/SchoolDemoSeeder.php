<?php

namespace Database\Seeders;

use App\Models\AcademicLevel;
use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Semester;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Database\Seeder;

class SchoolDemoSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::updateOrCreate(
            ['name' => '2026/2027'],
            [
                'starts_on' => '2026-07-01',
                'ends_on' => '2027-06-30',
                'is_active' => true,
            ]
        );

        $semester = Semester::updateOrCreate(
            ['academic_year_id' => $academicYear->id, 'name' => 'Ganjil'],
            [
                'starts_on' => '2026-07-01',
                'ends_on' => '2026-12-31',
                'is_active' => true,
            ]
        );

        SchoolSetting::query()->firstOrCreate(
            ['school_name' => 'SDIT Cahaya Sunnah'],
            [
                'npsn' => '12345678',
                'address' => 'Jl. Pendidikan No. 1',
                'phone' => '021-123456',
                'email' => 'info@cahayasunnah.local',
                'principal_name' => 'Kepala Sekolah',
                'active_semester_id' => $semester->id,
            ]
        );

        $teachers = collect([
            ['full_name' => 'Ahmad Fauzi', 'position' => 'Guru Kelas', 'phone' => '081200000001'],
            ['full_name' => 'Siti Aminah', 'position' => 'Guru Kelas', 'phone' => '081200000002'],
            ['full_name' => 'Budi Santoso', 'position' => 'BK', 'phone' => '081200000003'],
        ])->map(fn (array $teacher) => Teacher::updateOrCreate(
            ['full_name' => $teacher['full_name']],
            $teacher + ['status' => 'active']
        ));

        $levels = collect([1, 2])->mapWithKeys(fn (int $level) => [
            $level => AcademicLevel::updateOrCreate(
                ['numeric_value' => $level],
                ['name' => "Kelas {$level}"]
            ),
        ]);

        $classes = collect([
            ['academic_level_id' => $levels[1]->id, 'name' => 'A', 'homeroom_teacher_id' => $teachers[0]->id, 'sort_order' => 1],
            ['academic_level_id' => $levels[2]->id, 'name' => 'A', 'homeroom_teacher_id' => $teachers[1]->id, 'sort_order' => 2],
        ])->map(fn (array $class) => SchoolClass::updateOrCreate(
            ['academic_level_id' => $class['academic_level_id'], 'name' => $class['name']],
            $class + ['status' => 'active']
        ));

        for ($i = 1; $i <= 10; $i++) {
            Student::updateOrCreate(
                ['nis' => str_pad((string) $i, 6, '0', STR_PAD_LEFT)],
                [
                    'nisn' => '100000000'.$i,
                    'full_name' => 'Siswa Demo '.$i,
                    'class_id' => $classes[$i % 2]->id,
                    'gender' => $i % 2 === 0 ? 'female' : 'male',
                    'guardian_name' => 'Wali Siswa '.$i,
                    'guardian_phone' => '0813000000'.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                    'address' => 'Alamat siswa demo '.$i,
                    'status' => 'active',
                ]
            );
        }
    }
}
