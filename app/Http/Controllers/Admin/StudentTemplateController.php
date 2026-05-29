<?php

namespace App\Http\Controllers\Admin;

use App\Exports\StudentTemplateExport;
use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentTemplateController extends Controller
{
    public function __invoke(Request $request): BinaryFileResponse
    {
        $this->authorize('import', Student::class);

        return Excel::download(new StudentTemplateExport, 'template-import-siswa.xlsx');
    }
}
