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

class GuardianDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_murid_can_view_guardian_dashboard_with_connected_data(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir']);
        $violationType = ViolationType::factory()->create(['name' => 'Terlambat masuk kelas', 'points' => 10]);
        $characterType = CharacterPointType::factory()->create(['name' => 'Membantu Guru', 'points' => 5]);
        $year = AcademicYear::factory()->create(['name' => '2026/2027 Guardian Dashboard', 'is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        $guardian = User::factory()->create(['email' => 'wali@cahayasunnah.local']);
        $guardian->assignRole('wali-murid');

        StudentAttendance::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'attendance_status_id' => $status->id]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'violation_type_id' => $violationType->id, 'semester_id' => $semester->id, 'points_snapshot' => 10, 'status' => 'validated']);
        StudentCharacterPoint::factory()->create(['student_id' => $student->id, 'class_id' => $class->id, 'character_point_type_id' => $characterType->id, 'semester_id' => $semester->id, 'points_snapshot' => 5]);

        $this->actingAs($guardian)->get(route('guardian.dashboard'))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Guardian/Dashboard')
            ->has('children', 1)
            ->where('summary.child_count', 1)
            ->where('summary.total_points', 10)
            ->where('summary.character_points', 5)
            ->has('latestAttendances', 1)
            ->has('latestViolations', 1)
            ->has('latestCharacterPoints', 1)
        );
        $this->assertTrue($guardian->guardianStudents()->whereKey($student->id)->exists());
    }

    public function test_guru_cannot_view_guardian_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('guardian.dashboard'))->assertForbidden();
    }
}
