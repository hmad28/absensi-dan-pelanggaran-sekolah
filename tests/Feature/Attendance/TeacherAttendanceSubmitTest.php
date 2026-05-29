<?php

namespace Tests\Feature\Attendance;

use App\Models\AttendanceStatus;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use Database\Seeders\AttendanceStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TeacherAttendanceSubmitTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_submit_teacher_attendance(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $teachers = Teacher::factory()->count(2)->create(['status' => 'active']);
        Teacher::factory()->create(['status' => 'inactive']);
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();

        $this->actingAs($admin)->post(route('attendance.teachers.store'), [
            'date' => '2026-05-25',
            'attendances' => $teachers->map(fn (Teacher $teacher) => [
                'teacher_id' => $teacher->id,
                'attendance_status_id' => $present->id,
                'note' => null,
            ])->all(),
        ])->assertRedirect(route('attendance.teachers.index', ['date' => '2026-05-25']));

        $this->assertSame(2, TeacherAttendance::count());
        $this->assertDatabaseHas('teacher_attendance_submissions', ['date' => '2026-05-25']);
    }
}
