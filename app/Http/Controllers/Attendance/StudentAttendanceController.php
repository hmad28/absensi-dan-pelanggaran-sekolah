<?php

namespace App\Http\Controllers\Attendance;

use App\Actions\Attendance\CorrectStudentAttendanceAction;
use App\Actions\Attendance\SubmitStudentAttendanceAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Attendance\CorrectStudentAttendanceRequest;
use App\Http\Requests\Attendance\StoreStudentAttendanceRequest;
use App\Models\AttendanceClassSubmission;
use App\Models\AttendanceStatus;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Services\SchoolNotificationService;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentAttendanceController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('attendance.students.input'), 403);

        $date = $request->string('date')->toString() ?: today()->toDateString();
        $classId = $request->string('class_id')->toString();
        $statusId = $request->string('status_id')->toString();
        $scanState = $request->string('scan_state')->toString() ?: 'scanned';
        $scanState = in_array($scanState, ['scanned', 'unscanned', 'all'], true) ? $scanState : 'scanned';
        $schoolClass = $classId ? SchoolClass::query()->with('academicLevel:id,name,numeric_value')->find($classId) : null;
        $alpha = AttendanceStatus::query()->where('code', 'A')->first();

        $attendanceByStudent = StudentAttendance::query()
            ->with(['status:id,code,name,color'])
            ->when($schoolClass, fn ($query) => $query->where('class_id', $schoolClass->id))
            ->whereDate('date', $date)
            ->get()
            ->keyBy('student_id');

        $attendances = Student::query()
            ->with('schoolClass.academicLevel:id,name,numeric_value')
            ->where('status', 'active')
            ->when($schoolClass, fn ($query) => $query->where('class_id', $schoolClass->id))
            ->orderBy('full_name')
            ->get(['id', 'full_name', 'nis', 'class_id'])
            ->map(function (Student $student) use ($attendanceByStudent, $alpha) {
                $attendance = $attendanceByStudent->get($student->id);
                $status = $attendance?->status ?? $alpha;

                return [
                    'id' => $attendance?->id ?? 'student-'.$student->id,
                    'student' => $student,
                    'scanned' => (bool) $attendance,
                    'attendance_status_id' => $attendance?->attendance_status_id ?? $alpha?->id,
                    'arrival_time' => $attendance?->arrival_time,
                    'departure_time' => $attendance?->departure_time,
                    'status' => $status,
                    'note' => $attendance?->note,
                ];
            })
            ->filter(fn (array $row) => $scanState === 'all' || ($scanState === 'scanned' ? $row['scanned'] : ! $row['scanned']))
            ->filter(fn (array $row) => blank($statusId) || $row['attendance_status_id'] === $statusId)
            ->values();

        return Inertia::render('Attendance/Students/Index', [
            'classes' => SchoolClass::query()->with('academicLevel:id,name,numeric_value')->where('status', 'active')->orderBy('sort_order')->get(),
            'statuses' => AttendanceStatus::query()->where('is_active', true)->orderBy('sort_order')->get(['id', 'code', 'name', 'slug', 'color']),
            'selectedClass' => $schoolClass,
            'date' => $date,
            'attendances' => $attendances,
            'filters' => [
                'class_id' => $classId,
                'date' => $date,
                'status_id' => $statusId,
                'scan_state' => $scanState,
            ],
            'submitted' => $schoolClass ? AttendanceClassSubmission::where('class_id', $schoolClass->id)->where('date', $date)->exists() : false,
            'canManageQr' => $request->user()->can('attendance.qr.manage'),
        ]);
    }

    public function store(StoreStudentAttendanceRequest $request, SubmitStudentAttendanceAction $action, SchoolNotificationService $notifications): RedirectResponse
    {
        $schoolClass = SchoolClass::findOrFail($request->validated('class_id'));
        $attendances = $action->execute($request->user(), $schoolClass, $request->validated('date'), $request->validated('attendances'));

        $attendances->each(fn (StudentAttendance $attendance) => $notifications->notifyAbsentStudent($attendance));

        return redirect()
            ->route('attendance.students.index', ['class_id' => $schoolClass->id, 'date' => $request->validated('date')])
            ->with('success', 'Absensi siswa berhasil dikirim.');
    }

    public function finalize(Request $request, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('attendance.students.input'), 403);

        $data = $request->validate([
            'class_id' => ['required', 'uuid', 'exists:classes,id'],
            'date' => ['required', 'date'],
        ]);

        $exists = StudentAttendance::query()
            ->where('class_id', $data['class_id'])
            ->whereDate('date', $data['date'])
            ->exists();

        if (! $exists) {
            return back()->withErrors(['date' => 'Belum ada siswa yang terscan atau tercatat untuk tanggal ini.']);
        }

        $submission = AttendanceClassSubmission::firstOrCreate(
            ['class_id' => $data['class_id'], 'date' => $data['date']],
            ['submitted_by' => $request->user()->id, 'submitted_at' => now()]
        );

        StudentAttendance::query()
            ->where('class_id', $data['class_id'])
            ->whereDate('date', $data['date'])
            ->whereNull('locked_at')
            ->update(['locked_at' => now(), 'submitted_by' => $request->user()->id]);

        $logger->log('attendance.students.finalized', $submission, [
            'class_id' => $data['class_id'],
            'date' => $data['date'],
        ], $request);

        return back()->with('success', 'Absensi hasil scan berhasil dikunci.');
    }

    public function correct(CorrectStudentAttendanceRequest $request, StudentAttendance $studentAttendance, CorrectStudentAttendanceAction $action): RedirectResponse
    {
        $action->execute($request->user(), $studentAttendance, $request->validated('attendance_status_id'), $request->validated('note'));

        return back()->with('success', 'Absensi siswa berhasil dikoreksi.');
    }
}
