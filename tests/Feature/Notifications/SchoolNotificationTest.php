<?php

namespace Tests\Feature\Notifications;

use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\SchoolNotification;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationThreshold;
use App\Models\ViolationType;
use Database\Seeders\AttendanceStatusSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_alpha_attendance_creates_notification(): void
    {
        $this->seed([RolePermissionSeeder::class, AttendanceStatusSeeder::class]);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $student->guardianUsers()->attach($guardian->id, ['relationship' => 'Ayah']);
        $absent = AttendanceStatus::where('code', 'A')->firstOrFail();

        $this->actingAs($admin)->post(route('attendance.students.store'), [
            'class_id' => $class->id,
            'date' => '2026-05-25',
            'attendances' => [[
                'student_id' => $student->id,
                'attendance_status_id' => $absent->id,
                'note' => null,
            ]],
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_notifications', ['type' => 'attendance_absent', 'student_id' => $student->id, 'target_role' => 'bk-walas']);
        $this->assertDatabaseHas('school_notifications', ['type' => 'attendance_absent', 'student_id' => $student->id, 'target_user_id' => $guardian->id]);
    }

    public function test_validated_heavy_violation_creates_notification(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $bk = User::factory()->create();
        $bk->assignRole('bk-walas');
        $class = SchoolClass::factory()->create();
        $semester = Semester::factory()->create(['is_active' => true]);
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $type = ViolationType::factory()->create(['category' => 'berat', 'points' => 50]);
        $violation = StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'semester_id' => $semester->id,
            'violation_type_id' => $type->id,
            'category_snapshot' => 'berat',
            'points_snapshot' => 50,
            'status' => 'pending',
        ]);

        $this->actingAs($bk)->patch(route('student-violations.validate', $violation))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_notifications', ['type' => 'heavy_violation', 'student_id' => $student->id, 'target_role' => 'kepala-sekolah']);
    }

    public function test_threshold_crossing_creates_notification(): void
    {
        $this->seed(RolePermissionSeeder::class);
        ViolationThreshold::factory()->create(['points' => 25, 'label' => 'Peringatan', 'sort_order' => 1]);
        $bk = User::factory()->create();
        $bk->assignRole('bk-walas');
        $class = SchoolClass::factory()->create();
        $semester = Semester::factory()->create(['is_active' => true]);
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $type = ViolationType::factory()->create(['category' => 'sedang', 'points' => 25]);
        $violation = StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'semester_id' => $semester->id,
            'violation_type_id' => $type->id,
            'category_snapshot' => 'sedang',
            'points_snapshot' => 25,
            'status' => 'pending',
        ]);

        $this->actingAs($bk)->patch(route('student-violations.validate', $violation))->assertSessionHasNoErrors();

        $this->assertDatabaseHas('school_notifications', ['type' => 'violation_threshold', 'student_id' => $student->id, 'target_role' => 'bk-walas']);
    }

    public function test_wali_murid_cannot_read_unrelated_notification(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');
        $notification = SchoolNotification::factory()->create(['target_role' => 'bk-walas', 'target_user_id' => null]);

        $this->actingAs($guardian)->patch(route('notifications.read', $notification))->assertForbidden();
    }
}
