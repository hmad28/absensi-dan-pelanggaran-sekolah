<?php

use App\Http\Controllers\Admin\AcademicCalendarHolidayController;
use App\Http\Controllers\Admin\SchoolClassController;
use App\Http\Controllers\Admin\SchoolSettingController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\StudentImportController;
use App\Http\Controllers\Admin\StudentTemplateController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Attendance\AttendanceRecapController;
use App\Http\Controllers\Attendance\QrStudentAttendanceController;
use App\Http\Controllers\Attendance\StudentAttendanceController;
use App\Http\Controllers\Attendance\TeacherAttendanceController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\CharacterPoints\CharacterPointTypeController;
use App\Http\Controllers\CharacterPoints\StudentCharacterPointController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Guardian\GuardianDashboardController;
use App\Http\Controllers\Guardian\GuardianStudentReportController;
use App\Http\Controllers\Notifications\SchoolNotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Reports\ReportController;
use App\Http\Controllers\Reports\StudentReportController;
use App\Http\Controllers\Violations\StudentViolationController;
use App\Http\Controllers\Violations\ViolationTypeController;
use App\Http\Controllers\WhatsApp\WhatsAppMessageController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', DashboardController::class)->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/settings/school', [SchoolSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings/school', [SchoolSettingController::class, 'update'])->name('settings.update');

    Route::resource('classes', SchoolClassController::class)->except(['show']);
    Route::get('students/import', [StudentImportController::class, 'create'])->name('students.import.create');
    Route::post('students/import', [StudentImportController::class, 'store'])->name('students.import.store');
    Route::get('students/template', StudentTemplateController::class)->name('students.template');
    Route::get('students/{student}/qr-token', [QrStudentAttendanceController::class, 'studentQr'])->name('students.qr-token');
    Route::post('students/{student}/qr-token/regenerate', [QrStudentAttendanceController::class, 'regenerateStudentQr'])->name('students.qr-token.regenerate');
    Route::resource('students', StudentController::class);
    Route::resource('teachers', TeacherController::class)->except(['show']);
    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('academic-calendar/holidays', AcademicCalendarHolidayController::class)
        ->parameters(['holidays' => 'holiday'])
        ->names('academic-calendar.holidays')
        ->except(['show']);

    Route::get('attendance/students', [StudentAttendanceController::class, 'index'])->name('attendance.students.index');
    Route::post('attendance/students/finalize', [StudentAttendanceController::class, 'finalize'])->name('attendance.students.finalize');
    Route::post('attendance/students', [StudentAttendanceController::class, 'store'])->name('attendance.students.store');
    Route::patch('attendance/students/{studentAttendance}', [StudentAttendanceController::class, 'correct'])->name('attendance.students.correct');
    Route::get('attendance/students/recap', [AttendanceRecapController::class, 'students'])->name('attendance.students.recap');
    Route::get('attendance/students/qr', [QrStudentAttendanceController::class, 'index'])->name('attendance.students.qr.index');
    Route::post('attendance/students/qr/session', [QrStudentAttendanceController::class, 'session'])->name('attendance.students.qr.session');
    Route::post('attendance/students/qr/scan', [QrStudentAttendanceController::class, 'scan'])->name('attendance.students.qr.scan');
    Route::get('attendance/students/{student}/qr-token', [QrStudentAttendanceController::class, 'studentQr'])->name('attendance.students.qr.student');

    Route::get('attendance/teachers', [TeacherAttendanceController::class, 'index'])->name('attendance.teachers.index');
    Route::post('attendance/teachers', [TeacherAttendanceController::class, 'store'])->name('attendance.teachers.store');
    Route::patch('attendance/teachers/{teacherAttendance}', [TeacherAttendanceController::class, 'correct'])->name('attendance.teachers.correct');
    Route::get('attendance/teachers/recap', [AttendanceRecapController::class, 'teachers'])->name('attendance.teachers.recap');

    Route::resource('character-point-types', CharacterPointTypeController::class)->except(['show']);
    Route::resource('student-character-points', StudentCharacterPointController::class)->only(['index', 'create', 'store']);

    Route::resource('violation-types', ViolationTypeController::class)->except(['show']);
    Route::get('student-violations/pending', [StudentViolationController::class, 'pending'])->name('student-violations.pending');
    Route::patch('student-violations/{studentViolation}/validate', [StudentViolationController::class, 'validateViolation'])->name('student-violations.validate');
    Route::patch('student-violations/{studentViolation}/reject', [StudentViolationController::class, 'reject'])->name('student-violations.reject');
    Route::resource('student-violations', StudentViolationController::class)->only(['index', 'create', 'store']);

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/students', [StudentReportController::class, 'index'])->name('reports.students.index');
    Route::get('reports/students/{student}', [StudentReportController::class, 'show'])->name('reports.students.show');
    Route::get('reports/student-attendance', [ReportController::class, 'studentAttendance'])->name('reports.student-attendance');
    Route::get('reports/student-attendance/excel', [ReportController::class, 'studentAttendanceExcel'])->name('reports.student-attendance.excel');
    Route::get('reports/teacher-attendance', [ReportController::class, 'teacherAttendance'])->name('reports.teacher-attendance');
    Route::get('reports/teacher-attendance/excel', [ReportController::class, 'teacherAttendanceExcel'])->name('reports.teacher-attendance.excel');
    Route::get('reports/violations', [ReportController::class, 'violations'])->name('reports.violations');
    Route::get('reports/violations/excel', [ReportController::class, 'violationsExcel'])->name('reports.violations.excel');
    Route::get('reports/character-points/excel', [ReportController::class, 'characterPointsExcel'])->name('reports.character-points.excel');
    Route::get('reports/parent-call-letter', [ReportController::class, 'parentCallLetter'])->name('reports.parent-call-letter');

    Route::get('notifications', [SchoolNotificationController::class, 'index'])->name('notifications.index');
    Route::patch('notifications/read-all', [SchoolNotificationController::class, 'readAll'])->name('notifications.read-all');
    Route::patch('notifications/{schoolNotification}/read', [SchoolNotificationController::class, 'read'])->name('notifications.read');

    Route::get('guardian/dashboard', GuardianDashboardController::class)->name('guardian.dashboard');
    Route::get('guardian/students/{student}', GuardianStudentReportController::class)->name('guardian.students.show');

    Route::get('whatsapp', [WhatsAppMessageController::class, 'index'])->name('whatsapp.index');
    Route::get('whatsapp/attendance/{studentAttendance}', [WhatsAppMessageController::class, 'previewAttendance'])->name('whatsapp.attendance.preview');
    Route::post('whatsapp/attendance/{studentAttendance}', [WhatsAppMessageController::class, 'prepareAttendance'])->name('whatsapp.attendance.prepare');
    Route::get('whatsapp/violations/{studentViolation}', [WhatsAppMessageController::class, 'previewViolation'])->name('whatsapp.violations.preview');
    Route::post('whatsapp/violations/{studentViolation}', [WhatsAppMessageController::class, 'prepareViolation'])->name('whatsapp.violations.prepare');
    Route::get('whatsapp/broadcast', [WhatsAppMessageController::class, 'broadcast'])->name('whatsapp.broadcast');
    Route::post('whatsapp/broadcast', [WhatsAppMessageController::class, 'prepareBroadcast'])->name('whatsapp.broadcast.prepare');

    Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup', [BackupController::class, 'store'])->name('backup.store');
    Route::get('backup/{backupLog}', [BackupController::class, 'download'])->name('backup.download');
});

require __DIR__.'/auth.php';
