<?php

namespace Tests\Feature\WhatsApp;

use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use App\Models\WhatsAppMessage;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhatsAppMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_preview_attendance_message(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $attendance = $this->attendance();
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)
            ->get(route('whatsapp.attendance.preview', $attendance))
            ->assertOk()
            ->assertSee('WhatsApp');
    }

    public function test_staff_can_prepare_violation_message_and_store_history(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $violation = $this->violation();
        $bk = User::factory()->create();
        $bk->assignRole('bk-walas');

        $this->actingAs($bk)
            ->post(route('whatsapp.violations.prepare', $violation))
            ->assertRedirect(route('whatsapp.index'));

        $this->assertDatabaseHas('whatsapp_messages', [
            'user_id' => $bk->id,
            'student_id' => $violation->student_id,
            'student_violation_id' => $violation->id,
            'message_type' => 'violation',
            'status' => 'prepared',
        ]);
    }

    public function test_user_without_whatsapp_permission_gets_forbidden(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $attendance = $this->attendance();
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)
            ->get(route('whatsapp.attendance.preview', $attendance))
            ->assertForbidden();
    }

    public function test_missing_guardian_phone_blocks_preview(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $attendance = $this->attendance(['guardian_phone' => null]);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)
            ->from(route('whatsapp.index'))
            ->get(route('whatsapp.attendance.preview', $attendance))
            ->assertRedirect(route('whatsapp.index'))
            ->assertSessionHas('error');
    }

    public function test_broadcast_requires_confirmation_and_creates_history_for_selected_attendance(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $class = SchoolClass::factory()->create();
        $attendance = $this->attendance(['guardian_phone' => '081234567890'], $class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');

        $this->actingAs($admin)
            ->post(route('whatsapp.broadcast.prepare'), [
                'attendance_ids' => [$attendance->id],
                'confirm_broadcast' => false,
            ])
            ->assertSessionHasErrors('confirm_broadcast');

        $this->actingAs($admin)
            ->post(route('whatsapp.broadcast.prepare'), [
                'attendance_ids' => [$attendance->id],
                'confirm_broadcast' => true,
            ])
            ->assertRedirect(route('whatsapp.index'));

        $this->assertSame(1, WhatsAppMessage::query()->where('student_attendance_id', $attendance->id)->count());
    }

    private function attendance(array $studentAttributes = [], ?SchoolClass $class = null): StudentAttendance
    {
        $class ??= SchoolClass::factory()->create();
        $student = Student::factory()->create([
            ...$studentAttributes,
            'class_id' => $class->id,
            'guardian_name' => $studentAttributes['guardian_name'] ?? 'Wali Demo',
            'guardian_phone' => array_key_exists('guardian_phone', $studentAttributes) ? $studentAttributes['guardian_phone'] : '081234567890',
        ]);
        $status = AttendanceStatus::factory()->create(['name' => 'Hadir', 'code' => 'H']);

        return StudentAttendance::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'attendance_status_id' => $status->id,
        ]);
    }

    private function violation(): StudentViolation
    {
        $class = SchoolClass::factory()->create();
        $student = Student::factory()->create([
            'class_id' => $class->id,
            'guardian_name' => 'Wali Demo',
            'guardian_phone' => '081234567890',
        ]);
        $type = ViolationType::factory()->create(['name' => 'Terlambat', 'category' => 'ringan', 'points' => 5]);

        return StudentViolation::factory()->create([
            'student_id' => $student->id,
            'class_id' => $class->id,
            'violation_type_id' => $type->id,
            'category_snapshot' => $type->category,
            'points_snapshot' => $type->points,
            'status' => 'validated',
        ]);
    }
}
