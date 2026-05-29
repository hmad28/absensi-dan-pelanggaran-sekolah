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

class StudentAttendanceSubmitTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_submit_student_attendance_for_active_students(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $class = SchoolClass::factory()->create();
        $students = Student::factory()->count(3)->create(['class_id' => $class->id, 'status' => 'active']);
        Student::factory()->create(['class_id' => $class->id, 'status' => 'inactive']);
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();

        $this->actingAs($admin)->post(route('attendance.students.store'), [
            'class_id' => $class->id,
            'date' => '2026-05-25',
            'attendances' => $students->map(fn (Student $student) => [
                'student_id' => $student->id,
                'attendance_status_id' => $present->id,
                'note' => null,
            ])->all(),
        ])->assertRedirect(route('attendance.students.index', ['class_id' => $class->id, 'date' => '2026-05-25']));

        $this->assertSame(3, StudentAttendance::count());
        $this->assertDatabaseHas('attendance_class_submissions', ['class_id' => $class->id, 'date' => '2026-05-25']);
    }

    public function test_duplicate_student_attendance_submission_is_blocked(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $present = AttendanceStatus::where('code', 'H')->firstOrFail();
        $payload = [
            'class_id' => $class->id,
            'date' => '2026-05-25',
            'attendances' => [[
                'student_id' => $student->id,
                'attendance_status_id' => $present->id,
                'note' => null,
            ]],
        ];

        $this->actingAs($admin)->post(route('attendance.students.store'), $payload)->assertSessionHasNoErrors();
        $this->actingAs($admin)->post(route('attendance.students.store'), $payload)->assertSessionHasErrors('date');

        $this->assertSame(1, StudentAttendance::count());
    }
}
