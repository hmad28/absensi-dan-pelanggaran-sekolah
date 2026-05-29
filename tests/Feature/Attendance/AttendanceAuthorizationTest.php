<?php

namespace Tests\Feature\Attendance;

use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use App\Models\User;
use Database\Seeders\AttendanceStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guru_cannot_correct_student_attendance(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $guru = User::factory()->create();
        $admin = User::factory()->create();
        $guru->assignRole('guru-kelas');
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

        $this->actingAs($guru)->patch(route('attendance.students.correct', $attendance), [
            'attendance_status_id' => $sick->id,
        ])->assertForbidden();
    }

    public function test_guru_cannot_submit_teacher_attendance(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');
        $teacher = Teacher::factory()->create(['status' => 'active']);
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();

        $this->actingAs($guru)->post(route('attendance.teachers.store'), [
            'date' => '2026-05-25',
            'attendances' => [[
                'teacher_id' => $teacher->id,
                'attendance_status_id' => $present->id,
            ]],
        ])->assertForbidden();

        $this->assertSame(0, TeacherAttendance::count());
    }
}
