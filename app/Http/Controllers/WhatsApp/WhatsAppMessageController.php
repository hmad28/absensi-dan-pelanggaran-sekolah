<?php

namespace App\Http\Controllers\WhatsApp;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\WhatsAppMessage;
use App\Services\WhatsAppMessageService;
use App\Support\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use InvalidArgumentException;

class WhatsAppMessageController extends Controller
{
    public function index(Request $request): Response
    {
        abort_unless($request->user()->can('whatsapp.view'), 403);

        return Inertia::render('WhatsApp/Index', [
            'messages' => WhatsAppMessage::query()
                ->with(['student:id,full_name,nis,class_id', 'student.schoolClass.academicLevel:id,name,numeric_value', 'sender:id,name'])
                ->when($request->string('message_type')->toString(), fn ($query, string $type) => $query->where('message_type', $type))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'filters' => $request->only('message_type'),
        ]);
    }

    public function previewAttendance(Request $request, StudentAttendance $studentAttendance, WhatsAppMessageService $service): Response|RedirectResponse
    {
        abort_unless($request->user()->can('whatsapp.send'), 403);

        try {
            $payload = $service->attendancePreview($studentAttendance);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $studentAttendance->loadMissing(['student.schoolClass.academicLevel', 'status']);

        return Inertia::render('WhatsApp/Preview', [
            'sourceType' => 'attendance',
            'sourceId' => $studentAttendance->id,
            'student' => $this->studentPayload($studentAttendance->student),
            'summary' => [
                'label' => 'Absensi Siswa',
                'date' => $studentAttendance->date?->toDateString(),
                'status' => $studentAttendance->status?->name,
                'note' => $studentAttendance->note,
            ],
            'preview' => $payload,
            'prepareRoute' => route('whatsapp.attendance.prepare', $studentAttendance),
        ]);
    }

    public function prepareAttendance(Request $request, StudentAttendance $studentAttendance, WhatsAppMessageService $service, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('whatsapp.send'), 403);

        try {
            $payload = $service->attendancePreview($studentAttendance);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $message = WhatsAppMessage::create([
            ...$payload,
            'user_id' => $request->user()->id,
            'student_id' => $studentAttendance->student_id,
            'student_attendance_id' => $studentAttendance->id,
            'message_type' => 'attendance',
            'status' => 'prepared',
        ]);

        $logger->log('whatsapp.attendance.prepared', $message, [
            'student_attendance_id' => $studentAttendance->id,
            'student_id' => $studentAttendance->student_id,
        ], $request);

        return redirect()->route('whatsapp.index')
            ->with('success', 'Pesan WhatsApp absensi siap dibuka.')
            ->with('handoffUrl', $payload['handoff_url']);
    }

    public function previewViolation(Request $request, StudentViolation $studentViolation, WhatsAppMessageService $service): Response|RedirectResponse
    {
        abort_unless($request->user()->can('whatsapp.send'), 403);

        try {
            $payload = $service->violationPreview($studentViolation);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $studentViolation->loadMissing(['student.schoolClass.academicLevel', 'violationType']);

        return Inertia::render('WhatsApp/Preview', [
            'sourceType' => 'violation',
            'sourceId' => $studentViolation->id,
            'student' => $this->studentPayload($studentViolation->student),
            'summary' => [
                'label' => 'Pelanggaran Siswa',
                'date' => $studentViolation->date?->toDateString(),
                'status' => $studentViolation->status,
                'violation_type' => $studentViolation->violationType?->name,
                'category' => $studentViolation->category_snapshot,
                'points' => $studentViolation->points_snapshot,
                'note' => $studentViolation->note,
            ],
            'preview' => $payload,
            'prepareRoute' => route('whatsapp.violations.prepare', $studentViolation),
        ]);
    }

    public function prepareViolation(Request $request, StudentViolation $studentViolation, WhatsAppMessageService $service, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('whatsapp.send'), 403);

        try {
            $payload = $service->violationPreview($studentViolation);
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $message = WhatsAppMessage::create([
            ...$payload,
            'user_id' => $request->user()->id,
            'student_id' => $studentViolation->student_id,
            'student_violation_id' => $studentViolation->id,
            'message_type' => 'violation',
            'status' => 'prepared',
        ]);

        $logger->log('whatsapp.violation.prepared', $message, [
            'student_violation_id' => $studentViolation->id,
            'student_id' => $studentViolation->student_id,
        ], $request);

        return redirect()->route('whatsapp.index')
            ->with('success', 'Pesan WhatsApp pelanggaran siap dibuka.')
            ->with('handoffUrl', $payload['handoff_url']);
    }

    public function broadcast(Request $request, WhatsAppMessageService $service): Response
    {
        abort_unless($request->user()->can('whatsapp.broadcast'), 403);

        $classId = $request->string('class_id')->toString();
        $date = $request->string('date')->toString() ?: today()->toDateString();
        $items = collect();

        if ($classId) {
            $items = StudentAttendance::query()
                ->with(['student.schoolClass.academicLevel', 'status'])
                ->where('class_id', $classId)
                ->whereDate('date', $date)
                ->orderBy('date')
                ->get()
                ->map(function (StudentAttendance $attendance) use ($service): array {
                    try {
                        return [
                            'attendance_id' => $attendance->id,
                            'student' => $this->studentPayload($attendance->student),
                            'status' => $attendance->status?->name,
                            'can_send' => true,
                            'preview' => $service->attendancePreview($attendance),
                            'error' => null,
                        ];
                    } catch (InvalidArgumentException $exception) {
                        return [
                            'attendance_id' => $attendance->id,
                            'student' => $this->studentPayload($attendance->student),
                            'status' => $attendance->status?->name,
                            'can_send' => false,
                            'preview' => null,
                            'error' => $exception->getMessage(),
                        ];
                    }
                })
                ->values();
        }

        return Inertia::render('WhatsApp/Broadcast', [
            'classes' => SchoolClass::query()->with('academicLevel:id,name,numeric_value')->where('status', 'active')->orderBy('sort_order')->get(['id', 'academic_level_id', 'name']),
            'filters' => ['class_id' => $classId, 'date' => $date],
            'items' => $items,
        ]);
    }

    public function prepareBroadcast(Request $request, WhatsAppMessageService $service, ActivityLogger $logger): RedirectResponse
    {
        abort_unless($request->user()->can('whatsapp.broadcast'), 403);

        $data = $request->validate([
            'attendance_ids' => ['required', 'array', 'min:1'],
            'attendance_ids.*' => ['uuid', 'exists:student_attendances,id'],
            'confirm_broadcast' => ['accepted'],
        ]);

        $handoffUrls = [];
        $messages = collect($data['attendance_ids'])
            ->map(fn (string $id) => StudentAttendance::query()->with(['student.schoolClass.academicLevel', 'status'])->findOrFail($id))
            ->map(function (StudentAttendance $attendance) use ($request, $service, $logger, &$handoffUrls): WhatsAppMessage {
                $payload = $service->attendancePreview($attendance);
                $handoffUrls[] = $payload['handoff_url'];

                $message = WhatsAppMessage::create([
                    ...$payload,
                    'user_id' => $request->user()->id,
                    'student_id' => $attendance->student_id,
                    'student_attendance_id' => $attendance->id,
                    'message_type' => 'attendance',
                    'status' => 'prepared',
                ]);

                $logger->log('whatsapp.broadcast-attendance.prepared', $message, [
                    'student_attendance_id' => $attendance->id,
                    'student_id' => $attendance->student_id,
                ], $request);

                return $message;
            });

        return redirect()->route('whatsapp.index')
            ->with('success', $messages->count().' pesan WhatsApp broadcast siap dibuka dari riwayat.')
            ->with('handoffUrls', array_slice($handoffUrls, 0, 10));
    }

    /** @return array{id: string, full_name: string, nis: ?string, guardian_name: ?string, guardian_phone: ?string, class_name: ?string} */
    private function studentPayload($student): array
    {
        return [
            'id' => $student->id,
            'full_name' => $student->full_name,
            'nis' => $student->nis,
            'guardian_name' => $student->guardian_name,
            'guardian_phone' => $student->guardian_phone,
            'class_name' => $student->schoolClass?->display_name,
        ];
    }
}
