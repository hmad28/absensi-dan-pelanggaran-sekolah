<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Services\AttendanceSummaryService;
use App\Services\DashboardChartService;
use App\Services\ViolationSummaryService;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(AttendanceSummaryService $attendanceSummary, ViolationSummaryService $violationSummary, DashboardChartService $charts): Response
    {
        return Inertia::render('Dashboard', [
            'attendanceSummary' => $attendanceSummary->todayCounts(),
            'violationSummary' => [
                'pending_count' => $violationSummary->pendingCount(),
                'top_students' => $violationSummary->topPointStudents(),
            ],
            'masterDataSummary' => [
                'active_students' => Student::query()->where('status', 'active')->count(),
                'active_teachers' => Teacher::query()->where('status', 'active')->count(),
            ],
            'chartSummary' => $charts->summary(),
        ]);
    }
}
