<?php

namespace Tests\Unit\Services;

use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\Student;
use App\Models\StudentViolation;
use App\Models\ViolationThreshold;
use App\Services\ViolationPointService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ViolationPointServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_total_counts_only_validated_violations_and_resolves_threshold(): void
    {
        $year = AcademicYear::factory()->create(['is_active' => true]);
        $semester = Semester::factory()->create(['academic_year_id' => $year->id, 'is_active' => true]);
        $student = Student::factory()->create();
        ViolationThreshold::factory()->create(['points' => 25, 'label' => 'Peringatan Pertama', 'sort_order' => 1]);
        ViolationThreshold::factory()->create(['points' => 50, 'label' => 'Pemanggilan Orang Tua', 'sort_order' => 2]);
        StudentViolation::factory()->create(['student_id' => $student->id, 'semester_id' => $semester->id, 'points_snapshot' => 25, 'status' => 'validated']);
        StudentViolation::factory()->create(['student_id' => $student->id, 'semester_id' => $semester->id, 'points_snapshot' => 25, 'status' => 'pending']);
        StudentViolation::factory()->create(['student_id' => $student->id, 'semester_id' => $semester->id, 'points_snapshot' => 25, 'status' => 'rejected']);
        $service = app(ViolationPointService::class);

        $this->assertSame(25, $service->totalFor($student, $semester->id));
        $this->assertSame('Peringatan Pertama', $service->thresholdForPoints(25)?->label);
    }
}
