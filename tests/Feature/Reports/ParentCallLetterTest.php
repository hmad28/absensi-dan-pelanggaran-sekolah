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

class ParentCallLetterTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_download_parent_call_letter_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('admin-sekolah');
        $student = Student::factory()->create();
        $type = ViolationType::factory()->create();
        $semester = Semester::factory()->create(['is_active' => true]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'class_id' => $student->class_id, 'violation_type_id' => $type->id, 'semester_id' => $semester->id, 'status' => 'validated']);

        $this->actingAs($admin)->get(route('reports.parent-call-letter', ['student_id' => $student->id]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
}
