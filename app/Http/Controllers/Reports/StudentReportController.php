<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\StudentReportData;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentReportController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($this->canAccessReports($request), 403);

        $data = $request->validate([
            'search' => ['nullable', 'string'],
            'class_id' => ['nullable', 'uuid'],
        ]);

        $students = $this->scopedStudents($request)
            ->when($data['search'] ?? null, function (Builder $query, string $search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($data['class_id'] ?? null, fn (Builder $query, string $classId) => $query->where('class_id', $classId))
            ->orderBy('full_name')
            ->limit(100)
            ->get();

        return Inertia::render('Reports/StudentReports', [
            'students' => $students->map(fn (Student $student) => [
                'id' => $student->id,
                'nis' => $student->nis,
                'nisn' => $student->nisn,
                'full_name' => $student->full_name,
                'class_name' => $student->schoolClass?->display_name,
            ]),
            'classes' => $this->scopedClasses($request)->get(),
            'filters' => [
                'search' => $data['search'] ?? '',
                'class_id' => $data['class_id'] ?? '',
            ],
        ]);
    }

    public function show(Request $request, Student $student, StudentReportData $reportData): Response
    {
        abort_unless($this->canAccessReports($request), 403);
        abort_unless($this->scopedStudents($request)->whereKey($student->id)->exists(), 403);

        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        return Inertia::render('Reports/StudentReportShow', $reportData->build(
            $student,
            $data['from'] ?? null,
            $data['to'] ?? null,
        ));
    }

    private function canAccessReports(Request $request): bool
    {
        return $request->user()->can('reports.view-all') || $request->user()->hasRole('guru-kelas');
    }

    private function scopedStudents(Request $request): Builder
    {
        $query = Student::query()
            ->with('schoolClass.academicLevel:id,name,numeric_value')
            ->where('status', 'active');

        if ($request->user()->can('reports.view-all')) {
            return $query;
        }

        return $query->whereHas('schoolClass', fn (Builder $query) => $query->where('homeroom_teacher_id', $request->user()->teacher_id));
    }

    private function scopedClasses(Request $request): Builder
    {
        $query = SchoolClass::query()
            ->with('academicLevel:id,name,numeric_value')
            ->where('status', 'active')
            ->orderBy('sort_order');

        if ($request->user()->can('reports.view-all')) {
            return $query;
        }

        return $query->where('homeroom_teacher_id', $request->user()->teacher_id);
    }
}
