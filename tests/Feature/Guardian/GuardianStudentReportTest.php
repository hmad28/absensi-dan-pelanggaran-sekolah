<?php

namespace Tests\Feature\Guardian;

use App\Models\AcademicYear;
use App\Models\AttendanceStatus;
use App\Models\CharacterPointType;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentCharacterPoint;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuardianStudentReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_murid_can_view_linked_child_report_with_connected_data(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir']);
        $violationType = ViolationType::factory()->create(['points' => 10]);
        $characterType = CharacterPointType::factory()->create(['points' => 5]);
        $year = AcademicYear::factory()->create(['name' => '2026/2027 Guardian Report', 'is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');
        $guardian->guardianStudents()->attach($student->id);

        StudentAttendance::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'attendance_status_id' => $status->id, 'date' => today()]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'violation_type_id' => $violationType->id, 'semester_id' => $semester->id, 'date' => today(), 'points_snapshot' => 10, 'status' => 'validated']);
        StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'character_point_type_id' => $characterType->id, 'semester_id' => $semester->id, 'date' => today(), 'points_snapshot' => 5]);

        $this->actingAs($guardian)->get(route('guardian.students.show', $student))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Guardian/StudentShow')
            ->where('student.id', $student->id)
            ->has('attendances', 1)
            ->has('violations', 1)
            ->has('characterPoints', 1)
            ->where('summary.attendance_total', 1)
            ->where('summary.present_count', 1)
            ->where('summary.violation_count', 1)
            ->where('summary.character_count', 1)
            ->where('pointSummary.total', 10)
            ->where('pointSummary.character_total', 5)
        );
    }

    public function test_wali_murid_cannot_view_unlinked_child_report(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $linkedStudent = Student::factory()->create();
        $otherStudent = Student::factory()->create();
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');
        $guardian->guardianStudents()->attach($linkedStudent->id);

        $this->actingAs($guardian)->get(route('guardian.students.show', $otherStudent))->assertForbidden();
    }

    public function test_wali_murid_cannot_access_staff_routes(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)->get(route('students.index'))->assertForbidden();
        $this->actingAs($guardian)->get(route('reports.index'))->assertForbidden();
        $this->actingAs($guardian)->get(route('attendance.students.index'))->assertForbidden();
        $this->actingAs($guardian)->get(route('backup.index'))->assertForbidden();
    }
}
