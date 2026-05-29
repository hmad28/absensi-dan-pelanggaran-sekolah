<?php

namespace Tests\Feature\Attendance;

use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\User;
use Database\Seeders\AttendanceStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAttendanceCorrectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_bk_can_correct_student_attendance(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $bk = User::factory()->create();
        $bk->assignRole('bk-walas');
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id]);
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();
        $sick = AttendanceStatus::where('code', 'S')->firstOrFail();
        $attendance = StudentAttendance::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'attendance_status_id' => $present->id,
            'submitted_by' => $admin->id,
        ]);

        $this->actingAs($bk)->patch(route('attendance.students.correct', $attendance), [
            'attendance_status_id' => $sick->id,
            'note' => 'Surat dokter',
        ])->assertRedirect();

        $attendance->refresh();
        $this->assertSame($sick->id, $attendance->attendance_status_id);
        $this->assertSame($bk->id, $attendance->corrected_by);
    }
}
