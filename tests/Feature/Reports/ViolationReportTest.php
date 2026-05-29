<?php

namespace Tests\Feature\Reports;

use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\User;
use App\Models\ViolationType;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViolationReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_violation_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create();
        $type = ViolationType::factory()->create();
        $semester = Semester::factory()->create(['is_active' => true]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $student->class_id, 'violation_type_id' => $type->id, 'semester_id' => $semester->id, 'date' => '2026-05-26', 'status' => 'validated']);

        $this->actingAs($admin)->get(route('reports.violations', ['from' => '2026-05-01', 'to' => '2026-05-31']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
