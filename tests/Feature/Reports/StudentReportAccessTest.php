<?php

namespace Tests\Feature\Reports;

use App\Models\AcademicYear;
use App\Models\AttendanceStatus;
use App\Models\CharacterPointType;
use App\Models\SchoolClass;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentCharacterPoint;
use App\Models\StudentViolation;
use App\Models\Teacher;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentReportAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_student_report_selector_and_detail(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create();

        $this->actingAs($admin)->get(route('reports.students.index'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Reports/StudentReports')
            ->has('students', 1)
            ->where('students.0.id', $student->id)
        );

        $this->actingAs($admin)->get(route('reports.students.show', $student))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Reports/StudentReportShow')
            ->where('student.id', $student->id)
        );
    }

    public function test_guru_kelas_can_view_only_own_class_student_report(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $teacher = Teacher::factory()->create();
        $ownClass = SchoolClass::factory()->create(['homeroom_teacher_id' => $teacher->id]);
        $otherClass = SchoolClass::factory()->create();
        $ownStudent = Student::factory()->create(['class_id' => $ownClass->id]);
        $otherStudent = Student::factory()->create(['class_id' => $otherClass->id]);
        $guru = User::factory()->create(['teacher_id' => $teacher->id]);
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('reports.students.index'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Reports/StudentReports')
            ->has('students', 1)
            ->where('students.0.id', $ownStudent->id)
        );

        $this->actingAs($guru)->get(route('reports.students.show', $ownStudent))->assertOk();
        $this->actingAs($guru)->get(route('reports.students.show', $otherStudent))->assertForbidden();
    }

    public function test_guru_kelas_data_siswa_is_scoped_to_own_class(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $teacher = Teacher::factory()->create();
        $ownClass = SchoolClass::factory()->create(['homeroom_teacher_id' => $teacher->id]);
        $otherClass = SchoolClass::factory()->create();
        $ownStudent = Student::factory()->create(['class_id' => $ownClass->id]);
        $otherStudent = Student::factory()->create(['class_id' => $otherClass->id]);
        $guru = User::factory()->create(['teacher_id' => $teacher->id]);
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('students.index'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Students/Index')
            ->has('students.data', 1)
            ->where('students.data.0.id', $ownStudent->id)
        );

        $this->actingAs($guru)->get(route('students.show', $ownStudent))->assertOk();
        $this->actingAs($guru)->get(route('students.show', $otherStudent))->assertForbidden();
    }

    public function test_wali_murid_cannot_access_school_student_reports(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $student = Student::factory()->create();
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)->get(route('reports.students.index'))->assertForbidden();
        $this->actingAs($guardian)->get(route('reports.students.show', $student))->assertForbidden();
    }

    public function test_data_siswa_detail_contains_connected_report_data(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $status = AttendanceStatus::factory()->create(['code' => 'A', 'name' => 'Alpha']);
        $violationType = ViolationType::factory()->create(['points' => 10]);
        $characterType = CharacterPointType::factory()->create(['points' => 5]);
        $year = AcademicYear::factory()->create(['name' => '2026/2027 Student Report Access', 'is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);

        StudentAttendance::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'attendance_status_id' => $status->id, 'date' => today()]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'violation_type_id' => $violationType->id, 'semester_id' => $semester->id, 'date' => today(), 'points_snapshot' => 10, 'status' => 'validated']);
        StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'character_point_type_id' => $characterType->id, 'semester_id' => $semester->id, 'date' => today(), 'points_snapshot' => 5]);

        $this->actingAs($admin)->get(route('students.show', $student))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Students/Show')
            ->where('student.id', $student->id)
            ->where('summary.attendance_total', 1)
            ->where('summary.absent_count', 1)
            ->where('summary.violation_count', 1)
            ->where('summary.character_count', 1)
            ->where('pointSummary.total', 10)
            ->where('pointSummary.character_total', 5)
        );
    }
}
