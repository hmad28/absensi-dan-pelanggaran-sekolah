<?php

namespace Tests\Feature\Violations;

use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use App\Services\ViolationPointService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentViolationValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_validated_and_rejected_point_behavior(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $bk = User::factory()->create();
        $reporter = User::factory()->create();
        $bk->assignRole('bk-walas');
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        $student = Student::factory()->create();
        $type = ViolationType::factory()->create(['points' => 25]);
        $validated = StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'violation_type_id' => $type->id,
            'semester_id' => $semester->id,
            'points_snapshot' => 25,
            'status' => 'pending',
            'reported_by' => $reporter->id,
        ]);
        $rejected = StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'violation_type_id' => $type->id,
            'semester_id' => $semester->id,
            'points_snapshot' => 25,
            'status' => 'pending',
            'reported_by' => $reporter->id,
        ]);
        $service = app(ViolationPointService::class);

        $this->assertSame(0, $service->totalFor($student, $semester->id));

        $this->actingAs($bk)->patch(route('student-violations.validate', $validated))->assertRedirect();
        $this->assertSame(25, $service->totalFor($student, $semester->id));

        $this->actingAs($bk)->patch(route('student-violations.reject', $rejected), [
            'rejection_reason' => 'Data tidak sesuai',
        ])->assertRedirect();
        $this->assertSame(25, $service->totalFor($student, $semester->id));
        $this->assertSame('Data tidak sesuai', $rejected->refresh()->rejection_reason);
    }

    public function test_rejected_violation_requires_reason(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $bk = User::factory()->create();
        $bk->assignRole('bk-walas');
        $violation = StudentViolation::factory()->create(['status' => 'pending']);

        $this->actingAs($bk)->patch(route('student-violations.reject', $violation), [
            'rejection_reason' => '',
        ])->assertSessionHasErrors('rejection_reason');
    }
}
