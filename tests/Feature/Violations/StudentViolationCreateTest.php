<?php

namespace Tests\Feature\Violations;

use App\Models\AcademicYear;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentViolationCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_can_create_pending_student_violation(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $type = ViolationType::factory()->create(['category' => 'ringan', 'points' => 15, 'status' => 'active']);

        $this->actingAs($guru)->post(route('student-violations.store'), [
            'student_id' => $student->id,
            'violation_type_id' => $type->id,
            'date' => '2026-05-26',
            'note' => 'Catatan pelanggaran',
        ])->assertRedirect(route('student-violations.index'));

        $violation = StudentViolation::firstOrFail();
        $this->assertSame('pending', $violation->status);
        $this->assertSame($class->id, $violation->class_id);
        $this->assertSame($semester->id, $violation->semester_id);
        $this->assertSame(15, $violation->points_snapshot);
    }
}
