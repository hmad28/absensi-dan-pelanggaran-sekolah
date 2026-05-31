<?php

namespace Tests\Feature\Attendance;

use App\Models\AcademicCalendarHoliday;
use App\Models\AcademicYear;
use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\SchoolSetting;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use App\Services\QrAttendanceService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class QrStudentAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_open_sessionless_scanner(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        $this->actingAs($guru)
            ->get(route('attendance.students.qr.index', [
                'date' => today()->toDateString(),
                'scan_type' => 'arrival',
            ]))
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->component('Attendance/Students/QrScanner')
                ->where('filters.date', today()->toDateString())
                ->where('filters.scan_type', 'arrival')
            );
    }

    public function test_invalid_student_token_is_rejected(): void
    {
        $this->tokens();
        $guru = $this->guru();

        $this->actingAs($guru)
            ->from(route('attendance.students.qr.index'))
            ->post(route('attendance.students.qr.scan'), [
                'student_token' => 'student:wrong',
                'date' => today()->toDateString(),
                'scan_type' => 'arrival',
            ])
            ->assertRedirect(route('attendance.students.qr.index'))
            ->assertSessionHasErrors('student_token');
    }

    public function test_valid_arrival_scan_records_time_and_source(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 07:10:00');

        $this->actingAs($guru)
            ->post(route('attendance.students.qr.scan'), [
                'student_token' => $studentToken,
                'date' => today()->toDateString(),
                'scan_type' => 'arrival',
            ])
            ->assertRedirect();

        $attendance = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame('qr', $attendance->arrival_source);
        $this->assertSame('07:10', $attendance->arrival_time->format('H:i'));
        Carbon::setTestNow();
    }

    public function test_late_arrival_sets_late_status_note_and_validated_violation_points(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        $type = ViolationType::factory()->create(['name' => 'Terlambat masuk kelas', 'category' => 'ringan', 'points' => 10, 'status' => 'active']);
        $year = AcademicYear::factory()->create(['name' => '2026/2027 Late Test', 'is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        SchoolSetting::factory()->create(['student_attendance_late_after' => '07:00']);
        Carbon::setTestNow('2026-05-28 07:20:00');

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ]);

        $attendance = StudentAttendance::query()->with('status')->where('student_id', $student->id)->firstOrFail();
        $this->assertSame('T', $attendance->status->code);
        $this->assertStringContainsString('Terlambat otomatis', $attendance->note);

        $violation = StudentViolation::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame($type->id, $violation->violation_type_id);
        $this->assertSame($semester->id, $violation->semester_id);
        $this->assertSame('validated', $violation->status);
        $this->assertSame(10, $violation->points_snapshot);
        Carbon::setTestNow();
    }

    public function test_reused_arrival_scan_requires_confirmation_and_keeps_existing_time(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 07:05:00');
        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), ['student_token' => $studentToken, 'date' => today()->toDateString(), 'scan_type' => 'arrival']);

        Carbon::setTestNow('2026-05-28 07:30:00');
        $this->actingAs($guru)->from(route('attendance.students.qr.index'))->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasErrors('duplicate_scan');

        $attendance = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame('07:05', $attendance->arrival_time->format('H:i'));
        Carbon::setTestNow();
    }

    public function test_reused_arrival_scan_can_force_update_to_latest_time(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 07:05:00');
        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), ['student_token' => $studentToken, 'date' => today()->toDateString(), 'scan_type' => 'arrival']);

        Carbon::setTestNow('2026-05-28 07:30:00');
        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
            'force_update' => true,
        ])->assertSessionHasNoErrors();

        $attendance = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame('07:30', $attendance->arrival_time->format('H:i'));
        Carbon::setTestNow();
    }

    public function test_departure_scan_records_departure_time(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 13:30:00');

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'departure',
        ]);

        $attendance = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame('qr', $attendance->departure_source);
        $this->assertSame('13:30', $attendance->departure_time->format('H:i'));
        Carbon::setTestNow();
    }

    public function test_attendance_index_defaults_to_scanned_rows_only(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $guru = $this->guru();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => today()->toDateString(),
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('filters.scan_state', 'scanned')
            ->has('attendances', 0)
        );

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $attendance = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail();
        $this->assertSame($class->id, $attendance->class_id);
        $attendanceDate = $attendance->date->toDateString();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => $attendanceDate,
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('filters.scan_state', 'scanned')
            ->has('attendances', 1)
            ->where('attendances.0.student.id', $student->id)
            ->where('attendances.0.scanned', true)
        );
    }

    public function test_attendance_index_without_class_filter_shows_all_scanned_rows_for_date(): void
    {
        [$firstToken, $firstStudent] = $this->tokens();
        $secondClass = SchoolClass::factory()->create(['status' => 'active']);
        $secondStudent = Student::factory()->create(['class_id' => $secondClass->id, 'status' => 'active']);
        $secondToken = app(QrAttendanceService::class)->issueStudentToken($secondStudent);
        $guru = $this->guru();

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $firstToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $secondToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'date' => today()->toDateString(),
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('selectedClass', null)
            ->has('attendances', 2)
        );
    }

    public function test_attendance_index_shows_unscanned_before_cutoff_without_alpha(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        $unscanned = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $guru = $this->guru();
        SchoolSetting::factory()->create(['student_attendance_late_after' => '07:00']);
        Carbon::setTestNow('2026-05-28 06:30:00');

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => today()->toDateString(),
            'scan_state' => 'unscanned',
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('filters.scan_state', 'unscanned')
            ->where('lateCutoffPassed', false)
            ->has('attendances', 1)
            ->where('attendances.0.student.id', $unscanned->id)
            ->where('attendances.0.scanned', false)
            ->where('attendances.0.status', null)
            ->where('attendances.0.scan_state_label', 'Belum scan')
        );

        Carbon::setTestNow();
    }

    public function test_attendance_index_can_filter_unscanned_students_as_alpha_after_cutoff(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        $unscanned = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $alphaStatus = AttendanceStatus::query()->where('code', 'A')->firstOrFail();
        $guru = $this->guru();
        SchoolSetting::factory()->create(['student_attendance_late_after' => '07:00']);
        Carbon::setTestNow('2026-05-28 07:20:00');

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => today()->toDateString(),
            'scan_state' => 'unscanned',
            'status_id' => $alphaStatus->id,
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('lateCutoffPassed', true)
            ->has('attendances', 1)
            ->where('attendances.0.student.id', $unscanned->id)
            ->where('attendances.0.scanned', false)
            ->where('attendances.0.status.code', 'A')
            ->where('attendances.0.scan_state_label', 'Alpha')
        );

        Carbon::setTestNow();
    }

    public function test_attendance_index_can_show_all_students_with_scan_state(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        $unscanned = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $guru = $this->guru();

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => today()->toDateString(),
            'scan_state' => 'all',
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('filters.scan_state', 'all')
            ->has('attendances', 2)
            ->where('attendances.0.scanned', fn (bool $scanned) => is_bool($scanned))
            ->where('attendances.1.scanned', fn (bool $scanned) => is_bool($scanned))
        );
    }

    public function test_attendance_index_can_filter_scanned_rows_by_status(): void
    {
        [$studentToken, $student] = $this->tokens();
        $guru = $this->guru();
        $lateStatus = AttendanceStatus::query()->where('code', 'T')->firstOrFail();
        SchoolSetting::factory()->create(['student_attendance_late_after' => '07:00']);
        Carbon::setTestNow('2026-05-28 07:20:00');

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'date' => today()->toDateString(),
            'status_id' => $lateStatus->id,
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('filters.status_id', $lateStatus->id)
            ->has('attendances', 1)
            ->where('attendances.0.student.id', $student->id)
            ->where('attendances.0.status.code', 'T')
        );

        Carbon::setTestNow();
    }

    public function test_finalize_scanned_attendance_does_not_create_missing_students(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $guru = $this->guru();

        $this->actingAs($guru)->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertSessionHasNoErrors();

        $attendanceDate = StudentAttendance::query()->where('student_id', $student->id)->firstOrFail()->date->toDateString();

        $this->actingAs($guru)->post(route('attendance.students.finalize'), [
            'class_id' => $class->id,
            'date' => $attendanceDate,
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertSame(1, StudentAttendance::count());
        $this->assertDatabaseHas('attendance_class_submissions', [
            'class_id' => $class->id,
            'date' => $attendanceDate,
        ]);
    }

    public function test_student_qr_page_reuses_existing_token(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create(['status' => 'active']);
        $service = app(QrAttendanceService::class);
        $token = $service->issueStudentToken($student);

        $this->actingAs($admin)->get(route('students.qr-token', $student))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/QrToken')
            ->where('token', $token)
            ->where('hadToken', true)
        );

        $student->refresh();
        $this->assertSame(hash('sha256', $token), $student->qr_token_hash);
    }

    public function test_student_qr_can_be_regenerated_explicitly(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create(['status' => 'active']);
        $service = app(QrAttendanceService::class);
        $token = $service->issueStudentToken($student);

        $this->actingAs($admin)->post(route('students.qr-token.regenerate', $student))->assertRedirect(route('students.qr-token', $student));

        $student->refresh();
        $this->assertNotSame(hash('sha256', $token), $student->qr_token_hash);
    }

    public function test_attendance_index_holiday_shows_unscanned_without_alpha(): void
    {
        [$studentToken, $student] = $this->tokens();
        $class = $student->schoolClass;
        $unscanned = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 08:00:00');
        AcademicCalendarHoliday::create([
            'date' => today()->toDateString(),
            'name' => 'Libur sekolah',
            'status' => 'active',
        ]);

        $this->actingAs($guru)->get(route('attendance.students.index', [
            'class_id' => $class->id,
            'date' => today()->toDateString(),
            'scan_state' => 'unscanned',
        ]))->assertOk()->assertInertia(fn ($page) => $page
            ->component('Attendance/Students/Index')
            ->where('holiday.name', 'Libur sekolah')
            ->where('effectiveSchoolDay', false)
            ->has('attendances', 2)
            ->where('attendances.0.scanned', false)
            ->where('attendances.0.status', null)
            ->where('attendances.0.scan_state_label', 'Hari libur')
        );

        Carbon::setTestNow();
    }

    public function test_qr_scan_on_holiday_is_rejected_without_creating_attendance(): void
    {
        [$studentToken] = $this->tokens();
        $guru = $this->guru();
        Carbon::setTestNow('2026-05-28 07:10:00');
        AcademicCalendarHoliday::create([
            'date' => today()->toDateString(),
            'name' => 'Libur nasional',
            'status' => 'active',
        ]);

        $this->actingAs($guru)->from(route('attendance.students.qr.index'))->post(route('attendance.students.qr.scan'), [
            'student_token' => $studentToken,
            'date' => today()->toDateString(),
            'scan_type' => 'arrival',
        ])->assertRedirect(route('attendance.students.qr.index'))->assertSessionHasErrors('date');

        $this->assertSame(0, StudentAttendance::count());
        Carbon::setTestNow();
    }

    public function test_wali_murid_cannot_access_scanner(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $guardian = User::factory()->create();
        $guardian->assignRole('wali-murid');

        $this->actingAs($guardian)->get(route('attendance.students.qr.index'))->assertForbidden();
    }

    /** @return array{0: string, 1: Student} */
    private function tokens(): array
    {
        $this->seed(RolePermissionSeeder::class);
        AttendanceStatus::factory()->create(['code' => 'H', 'name' => 'Hadir', 'slug' => 'present']);
        AttendanceStatus::factory()->create(['code' => 'T', 'name' => 'Terlambat', 'slug' => 'late']);
        AttendanceStatus::factory()->create(['code' => 'A', 'name' => 'Alpha', 'slug' => 'absent']);
        $class = SchoolClass::factory()->create(['status' => 'active']);
        $student = Student::factory()->create(['class_id' => $class->id, 'status' => 'active']);
        $service = app(QrAttendanceService::class);
        $studentToken = $service->issueStudentToken($student);

        return [$studentToken, $student];
    }

    private function guru(): User
    {
        $guru = User::factory()->create();
        $guru->assignRole('guru-kelas');

        return $guru;
    }
}
