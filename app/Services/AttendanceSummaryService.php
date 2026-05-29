<?php

namespace App\Services;

use App\Models\AttendanceStatus;
use App\Models\StudentAttendance;
use App\Models\TeacherAttendance;
use Illuminate\Support\Collection;

class AttendanceSummaryService
{
    public function todayCounts(): array
    {
        $date = today()->toDateString();
        $statuses = AttendanceStatus::query()->where('is_active', true)->orderBy('sort_order')->get();

        return [
            'date' => $date,
            'students' => $this->countsFor(StudentAttendance::query()->where('date', $date)->get(), $statuses),
            'teachers' => $this->countsFor(TeacherAttendance::query()->where('date', $date)->get(), $statuses),
        ];
    }

    private function countsFor(Collection $attendances, Collection $statuses): array
    {
        $counts = $attendances->countBy('attendance_status_id');

        return $statuses->map(fn (AttendanceStatus $status): array => [
            'code' => $status->code,
            'name' => $status->name,
            'color' => $status->color,
            'total' => (int) ($counts[$status->id] ?? 0),
        ])->values()->all();
    }
}
