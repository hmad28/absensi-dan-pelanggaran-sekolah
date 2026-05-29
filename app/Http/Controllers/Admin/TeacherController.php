<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\StoreTeacherRequest;
use App\Http\Requests\MasterData\UpdateTeacherRequest;
use App\Models\Teacher;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TeacherController extends Controller
{
    public function index(Request $request): Response
    {
        $this->authorize('viewAny', Teacher::class);

        $teachers = Teacher::query()
            ->when($request->string('search')->toString(), function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('full_name', 'like', "%{$search}%")
                        ->orWhere('nip', 'like', "%{$search}%");
                });
            })
            ->orderBy('full_name')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Teachers/Index', [
            'teachers' => $teachers,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        $this->authorize('create', Teacher::class);

        return Inertia::render('Teachers/Create');
    }

    public function store(StoreTeacherRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $teacher = Teacher::create($request->validated() + ['can_input_teacher_attendance' => $request->boolean('can_input_teacher_attendance')]);
        $logger->log('teachers.created', $teacher, request: $request);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil dibuat.');
    }

    public function edit(Teacher $teacher): Response
    {
        $this->authorize('update', $teacher);

        return Inertia::render('Teachers/Edit', [
            'teacher' => $teacher,
        ]);
    }

    public function update(UpdateTeacherRequest $request, Teacher $teacher, ActivityLogger $logger): RedirectResponse
    {
        $teacher->update($request->validated() + ['can_input_teacher_attendance' => $request->boolean('can_input_teacher_attendance')]);
        $logger->log('teachers.updated', $teacher, request: $request);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil diperbarui.');
    }

    public function destroy(Request $request, Teacher $teacher, ActivityLogger $logger): RedirectResponse
    {
        $this->authorize('delete', $teacher);

        $teacher->delete();
        $logger->log('teachers.deleted', $teacher, request: $request);

        return redirect()->route('teachers.index')->with('success', 'Guru berhasil dihapus.');
    }
}
