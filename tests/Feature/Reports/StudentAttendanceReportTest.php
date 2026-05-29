<?php

namespace Tests\Feature\Reports;

use App\Models\AttendanceStatus;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAttendanceReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_student_attendance_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create();
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir']);
        StudentAttendance::factory()->create(['student_id' => $student->id, 'class_id' => $student->class_id, 'attendance_status_id' => $status->id, 'date' => '2026-05-26']);

        $this->actingAs($admin)->get(route('reports.student-attendance', ['from' => '2026-05-01', 'to' => '2026-05-31']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_guru_cannot_download_student_attendance_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)->get(route('reports.student-attendance', ['from' => '2026-05-01', 'to' => '2026-05-31']))->assertForbidden();
    }
}
