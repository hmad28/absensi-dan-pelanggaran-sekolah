<?php

namespace Tests\Feature\Dashboard;

use App\Models\AttendanceStatus;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_admin_can_view_dashboard_summaries(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create(['status' => 'active']);
        $teacher = Teacher::factory()->create(['status' => 'active']);
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir', 'is_active' => true]);
        $semester = Semester::factory()->create(['is_active' => true]);
        $type = ViolationType::factory()->create(['points' => 25]);

        StudentAttendance::factory()->create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'attendance_status_id' => $status->id,
            'date' => today()->toDateString(),
        ]);
        TeacherAttendance::factory()->create([
            'teacher_id' => $teacher->id,
            'attendance_status_id' => $status->id,
            'date' => today()->toDateString(),
        ]);
        StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $student->class_id,
            'violation_type_id' => $type->id,
            'semester_id' => $semester->id,
            'points_snapshot' => 25,
            'status' => 'validated',
        ]);
        StudentViolation::factory()->create(['semester_id' => $semester->id, 'status' => 'pending']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Dashboard')
                ->has('attendanceSummary.students')
                ->has('attendanceSummary.teachers')
                ->where('violationSummary.pending_count', 1)
                ->has('masterDataSummary.active_students')
                ->has('masterDataSummary.active_teachers')
                ->has('violationSummary.top_students', 1)
                ->has('chartSummary.attendanceTrend', 7)
                ->has('chartSummary.violationCategories')
                ->has('chartSummary.characterCategories')
            );
    }
}
