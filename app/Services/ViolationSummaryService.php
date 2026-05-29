<?php

namespace App\Services;

use App\Models\Semester;
use App\Models\StudentViolation;
use Illuminate\Support\Facades\DB;

class ViolationSummaryService
{
    public function topPointStudents(int $limit = 5): array
    {
        $semester = Semester::query()->where('is_active', true)->first();

        if (! $semester) {
            return [];
        }

        return StudentViolation::query()
            ->select('student_id', DB::raw('SUM(points_snapshot) as total_points'))
            ->with(['student.schoolClass.academicLevel'])
            ->where('semester_id', $semester->id)
            ->where('status', 'validated')
            ->groupBy('student_id')
            ->orderByDesc('total_points')
            ->limit($limit)
            ->get()
            ->map(fn (StudentViolation $violation): array => [
                'student_id' => $violation->student_id,
                'student_name' => $violation->student?->full_name ?? '-',
                'class_name' => $violation->student?->schoolClass?->display_name ?? '-',
                'total_points' => (int) $violation->total_points,
            ])
            ->values()
            ->all();
    }

    public function pendingCount(): int
    {
        return StudentViolation::query()->where('status', 'pending')->count();
    }
}
