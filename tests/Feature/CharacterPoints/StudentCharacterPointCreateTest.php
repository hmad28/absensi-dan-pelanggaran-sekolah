<?php

namespace Tests\Feature\CharacterPoints;

use App\Models\CharacterPointType;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\User;
use App\Services\CharacterPointService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentCharacterPointCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_record_character_point_with_snapshots(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $semester = Semester::factory()->create(['is_active' => true]);
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $type = CharacterPointType::factory()->create(['category' => 'akhlak', 'points' => 12, 'status' => 'active']);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->post(route('student-character-points.store'), [
            'student_id' => $student->id,
            'character_point_type_id' => $type->id,
            'date' => today()->toDateString(),
            'note' => 'Membantu teman piket.',
        ])->assertRedirect(route('student-character-points.index'));

        $this->assertDatabaseHas('student_character_points', [
            'student_id' => $student->id,
            'class_id' => $class->id,
            'character_point_type_id' => $type->id,
            'semester_id' => $semester->id,
            'category_snapshot' => 'akhlak',
            'points_snapshot' => 12,
            'recorded_by' => $guru->id,
        ]);
    }

    public function test_character_point_service_totals_semester_points(): void
    {
        $semester = Semester::factory()->create(['is_active' => true]);
        $student = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        \App\Models\StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'semester_id' => $semester->id, 'points_snapshot' => 7]);
        \App\Models\StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'semester_id' => $semester->id, 'points_snapshot' => 8]);
        \App\Models\StudentCharacterPoint::factory()->create(['student_id' => $otherStudent->id, 'semester_id' => $semester->id, 'points_snapshot' => 99]);

        $this->assertSame(15, app(CharacterPointService::class)->totalFor($student, $semester->id));
    }
}
