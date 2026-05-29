<?php

namespace Tests\Feature\Reports;

use App\Models\AttendanceStatus;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAttendanceReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_teacher_attendance_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $teacher = Teacher::factory()->create();
        $status = AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir']);
        TeacherAttendance::factory()->create(['teacher_id' => $teacher->id, 'attendance_status_id' => $status->id, 'date' => '2026-05-26']);

        $this->actingAs($admin)->get(route('reports.teacher-attendance', ['from' => '2026-05-01', 'to' => '2026-05-31']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
