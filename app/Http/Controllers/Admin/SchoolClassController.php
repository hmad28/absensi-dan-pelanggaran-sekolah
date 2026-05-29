<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreSchoolClassRequest;
use App\Http\Requests\MasterData\UpdateSchoolClassRequest;
use App\Models\AcademicLevel;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SchoolClassController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', SchoolClass::class);

        $classes = SchoolClass::query()
            ->with(['academicLevel:id,name,numeric_value', 'homeroomTeacher:id,full_name'])
            ->withCount('students')
            ->leftJoin('academic_levels', 'classes.academic_level_id', '=', 'academic_levels.id')
            ->select('classes.*')
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where('classes.name', 'like', "%{$search}%")
                    ->orWhere('academic_levels.name', 'like', "%{$search}%")
                    ->orWhere('academic_levels.numeric_value', 'like', "%{$search}%");
            })
            ->orderBy('academic_levels.numeric_value')
            ->orderBy('classes.sort_order')
            ->orderBy('classes.name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Classes/Index', [
            'classes' => $classes,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', SchoolClass::class);

        return Inertia::render('Classes/Create', [
            'academicLevels' => AcademicLevel::query()->orderBy('numeric_value')->get(['id', 'name', 'numeric_value']),
            'teachers' => Teacher::query()->where('status', 'active')->orderBy('full_name')->get(['id', 'full_name']),
        ]);
    }

    public function store(StoreSchoolClassRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $schoolClass = SchoolClass::create($request->validated());
        $logger->log('classes.created', $schoolClass, request: $request);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dibuat.');
    }

    public function edit(SchoolClass $class): Response
    {
        $this->authorize('update', $class);

        return Inertia::render('Classes/Edit', [
            'classItem' => $class->load(['academicLevel:id,name,numeric_value', 'homeroomTeacher:id,full_name']),
            'academicLevels' => AcademicLevel::query()->orderBy('numeric_value')->get(['id', 'name', 'numeric_value']),
            'teachers' => Teacher::query()->where('status', 'active')->orderBy('full_name')->get(['id', 'full_name']),
        ]);
    }

    public function update(UpdateSchoolClassRequest $request, SchoolClass $class, ActivityLogger $logger): RedirectResponse
    {
        $class->update($request->validated());
        $logger->log('classes.updated', $class, request: $request);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(Request $request, SchoolClass $class, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $class);

        $class->delete();
        $logger->log('classes.deleted', $class, request: $request);

        return redirect()->route('classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
