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

class TeacherAttendanceCorrectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_correct_teacher_attendance(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $teacher = Teacher::factory()->create();
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();
        $late = AttendanceStatus::where('code', 'T')->firstOrFail();
        $attendance = TeacherAttendance::factory()->create([
            'teacher_id' => $teacher->id,
            'attendance_status_id' => $present->id,
            'submitted_by' => $admin->id,
        ]);

        $this->actingAs($admin)->patch(route('attendance.teachers.correct', $attendance), [
            'attendance_status_id' => $late->id,
            'note' => 'Rapat pagi',
        ])->assertRedirect();

        $attendance->refresh();
        $this->assertSame($late->id, $attendance->attendance_status_id);
        $this->assertSame($admin->id, $attendance->corrected_by);
    }
}
