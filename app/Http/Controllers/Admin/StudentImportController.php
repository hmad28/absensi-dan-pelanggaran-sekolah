<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MasterData\ImportStudentsRequest;
use App\Imports\StudentsImport;
use App\Models\Student;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;
use Maatwebsite\Excel\Facades\Excel;

class StudentImportController extends Controller
{
    public function create(): Response
    {
        $this->authorize('import', Student::class);

        return Inertia::render('Students/Import');
    }

    public function store(ImportStudentsRequest $request, ActivityLogger $logger): RedirectResponse
    {
        $import = new StudentsImport;
        Excel::import($import, $request->file('file'));

        if ($import->rowErrors !== []) {
            return back()->with('importErrors', $import->rowErrors);
        }

        $logger->log('students.imported', properties: ['created_count' => $import->createdCount], request: $request);

        return redirect()->route('students.index')->with('success', "{$import->createdCount} siswa berhasil diimpor.");
    }
}
