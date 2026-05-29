<?php

namespace App\Services;

use App\Models\AttendanceStatus;
use App\Models\Semester;
use App\Models\StudentAttendance;
use App\Models\StudentCharacterPoint;
use App\Models\StudentViolation;
use Carbon\CarbonPeriod;

class DashboardChartService
{
    public function summary(): array
    {
        return [
            'attendanceTrend' => $this->attendanceTrend(),
            'violationCategories' => $this->violationCategories(),
            'characterCategories' => $this->characterCategories(),
        ];
    }

    private function attendanceTrend(): array
    {
        $from = today()->subDays(6);
        $to = today();
        $statuses = AttendanceStatus::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'code', 'name']);
        $attendances = StudentAttendance::query()
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->get(['attendance_status_id', 'date'])
            ->groupBy(fn (StudentAttendance $attendance) => $attendance->date->toDateString());

        return collect(CarbonPeriod::create($from, $to))->map(function ($date) use ($statuses, $attendances): array {
            $rows = $attendances->get($date->toDateString(), collect());
            $counts = $rows->countBy('attendance_status_id');

            return [
                'date' => $date->toDateString(),
                'label' => $date->format('d/m'),
                'statuses' => $statuses->map(fn (AttendanceStatus $status): array => [
                    'code' => $status->code,
                    'name' => $status->name,
                    'total' => (int) ($counts[$status->id] ?? 0),
                ])->values()->all(),
            ];
        })->values()->all();
    }

    private function violationCategories(): array
    {
        $semester = Semester::query()->where('is_active', true)->first();

        if (! $semester) {
            return [];
        }

        $counts = StudentViolation::query()
            ->where('semester_id', $semester->id)
            ->where('status', 'validated')
            ->get(['category_snapshot'])
            ->countBy('category_snapshot');

        return collect(['ringan', 'sedang', 'berat'])->map(fn (string $category): array => [
            'label' => ucfirst($category),
            'total' => (int) ($counts[$category] ?? 0),
        ])->all();
    }

    private function characterCategories(): array
    {
        $semester = Semester::query()->where('is_active', true)->first();

        if (! $semester) {
            return [];
        }

        return StudentCharacterPoint::query()
            ->where('semester_id', $semester->id)
            ->get(['category_snapshot', 'points_snapshot'])
            ->groupBy('category_snapshot')
            ->map(fn ($rows, string $category): array => [
                'label' => ucfirst($category),
                'total' => (int) $rows->sum('points_snapshot'),
            ])
            ->sortBy('label')
            ->values()
            ->all();
    }
}
