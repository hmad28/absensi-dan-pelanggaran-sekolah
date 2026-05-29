<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreStudentRequest;
use App\Http\Requests\MasterData\UpdateStudentRequest;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\StudentReportData;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Student::class);

        $students = $this->scopedStudents($request)
            ->with('schoolClass.academicLevel:id,name,numeric_value')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($request->string('class_id')->toString(), fn ($query, string $classId) => $query->where('class_id', $classId))
            ->when($request->string('status')->toString(), fn ($query, string $status) => $query->where('status', $status))
            ->orderBy('full_name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Students/Index', [
            'students' => $students,
            'classes' => $this->scopedClasses($request)->get(),
            'filters' => $request->only('search', 'class_id', 'status'),
            'canUpdateStudents' => $request->user()->can('students.update'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Student::class);

        return Inertia::render('Students/Create', [
            'classes' => SchoolClass::query()->with('academicLevel:id,name,numeric_value')->where('status', 'active')->orderBy('sort_order')->get(),
        ]);
    }

    public function store(StoreStudentRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $student = Student::create($request->validated());
        $logger->log('students.created', $student, request: $request);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil dibuat.');
    }

    public function show(Request $request, Student $student, StudentReportData $reportData): Response
    {
        $this->authorize('view', $student);

        return Inertia::render('Students/Show', array_merge($reportData->build($student), [
            'canUpdateStudent' => $request->user()->can('students.update'),
            'canManageQr' => $request->user()->can('attendance.qr.manage'),
        ]));
    }

    public function edit(Student $student): Response
    {
        $this->authorize('update', $student);

        return Inertia::render('Students/Edit', [
            'student' => $student->load('schoolClass.academicLevel:id,name,numeric_value'),
            'classes' => SchoolClass::query()->with('academicLevel:id,name,numeric_value')->where('status', 'active')->orderBy('sort_order')->get(),
        ]);
    }

    public function update(UpdateStudentRequest $request, Student $student, ActivityLogger $logger): RedirectResponse
    {
        $student->update($request->validated());
        $logger->log('students.updated', $student, request: $request);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Request $request, Student $student, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $student);

        $student->delete();
        $logger->log('students.deleted', $student, request: $request);

        return redirect()->route('students.index')->with('success', 'Siswa berhasil dihapus.');
    }

    private function scopedStudents(Request $request): Builder
    {
        $query = Student::query();

        if ($request->user()->can('reports.view-all')) {
            return $query;
        }

        if ($request->user()->hasRole('guru-kelas') && $request->user()->teacher_id) {
            return $query->whereHas('schoolClass', fn (Builder $query) => $query->where('homeroom_teacher_id', $request->user()->teacher_id));
        }

        return $query->whereRaw('1 = 0');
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

        if ($request->user()->hasRole('guru-kelas') && $request->user()->teacher_id) {
            return $query->where('homeroom_teacher_id', $request->user()->teacher_id);
        }

        return $query->whereRaw('1 = 0');
    }
}
