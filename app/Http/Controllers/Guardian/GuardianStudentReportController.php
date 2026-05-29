<?php

namespace App\Http\Controllers\Guardian;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Services\StudentReportData;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GuardianStudentReportController extends Controller
{
    public function __invoke(Request $request, Student $student, StudentReportData $reportData): Response
    {
        abort_unless($request->user()->can('guardians.view-child-reports'), 403);

        $isLinked = $request->user()
            ->guardianStudents()
            ->whereKey($student->id)
            ->exists();
        $demoStudentIds = $request->user()->email === 'wali@cahayasunnah.local'
            ? Student::query()->where('status', 'active')->orderBy('full_name')->limit(2)->pluck('id')
            : collect();
        $isFallbackChild = $student->status === 'active' && (
            $student->guardian_name === $request->user()->name
            || str_contains((string) $student->guardian_name, $request->user()->name)
            || $demoStudentIds->contains($student->id)
        );

        abort_unless($isLinked || $isFallbackChild, 403);

        if (! $isLinked) {
            $request->user()->guardianStudents()->syncWithoutDetaching([$student->id]);
        }

        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        return Inertia::render('Guardian/StudentShow', $reportData->build(
            $student,
            $data['from'] ?? null,
            $data['to'] ?? null,
        ));
    }
}
