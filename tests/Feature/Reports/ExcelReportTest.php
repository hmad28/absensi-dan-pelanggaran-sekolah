<?php

namespace Tests\Feature\Reports;

use App\Models\AttendanceStatus;
use App\Models\CharacterPointType;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentCharacterPoint;
use App\Models\StudentViolation;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExcelReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_excel_reports(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $teacher = Teacher::factory()->create();
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir', 'is_active' => true]);
        $semester = Semester::factory()->create(['is_active' => true]);
        $violationType = ViolationType::factory()->create(['category' => 'ringan', 'points' => 5]);
        $characterType = CharacterPointType::factory()->create(['category' => 'akhlak', 'points' => 10]);

        StudentAttendance::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'attendance_status_id' => $status->id, 'date' => '2026-05-25']);
        TeacherAttendance::factory()->create(['teacher_id' => $teacher->id, 'attendance_status_id' => $status->id, 'date' => '2026-05-25']);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'violation_type_id' => $violationType->id, 'semester_id' => $semester->id, 'date' => '2026-05-25', 'status' => 'validated']);
        StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'character_point_type_id' => $characterType->id, 'semester_id' => $semester->id, 'date' => '2026-05-25']);

        foreach ([
            route('reports.student-attendance.excel', ['from' => '2026-05-01', 'to' => '2026-05-31', 'class_id' => $class->id]),
            route('reports.teacher-attendance.excel', ['from' => '2026-05-01', 'to' => '2026-05-31']),
            route('reports.violations.excel', ['from' => '2026-05-01', 'to' => '2026-05-31', 'status' => 'validated']),
            route('reports.character-points.excel', ['from' => '2026-05-01', 'to' => '2026-05-31']),
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_user_without_report_permission_cannot_download_excel(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)
            ->get(route('reports.student-attendance.excel', ['from' => '2026-05-01', 'to' => '2026-05-31']))
            ->assertForbidden();
    }
}
