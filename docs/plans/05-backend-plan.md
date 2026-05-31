# Backend Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Implement secure Laravel backend for Cahaya Sunnah MVP with clear domain actions, validation, permissions, reports, and backup.

**Architecture:** Use Laravel controllers for HTTP boundaries, Form Requests for validation/authorization, Actions for workflows, Eloquent for persistence, Policies/Spatie for authorization, and Services for reusable domain calculations.

**Tech Stack:** Laravel 13, PHP 8.4 Docker runtime, MySQL 8.4, Spatie Permission, maatwebsite/excel, DomPDF, Laravel Storage, PHPUnit.

---

## 1. Backend Rules

1. Every write route must use Form Request.
2. Every domain write must create activity log.
3. Every multi-row write must run inside database transaction.
4. Every report query must avoid N+1.
5. Never interpolate request input into raw SQL or shell command.
6. Never trust uploaded file extension alone.
7. Keep unapproved v2 features out; Wali Murid portal, WhatsApp handoff, QR attendance, and academic calendar holidays are implemented only where explicitly marked.

## 2. Packages

Install packages:

```bash
composer require spatie/laravel-permission maatwebsite/excel barryvdh/laravel-dompdf
```

Publish config/migrations:

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

## 3. Enums

Create:

```text
app/Enums/Gender.php
app/Enums/RecordStatus.php
app/Enums/AttendanceStatusSlug.php
app/Enums/ViolationStatus.php
app/Enums/ViolationCategory.php
app/Enums/BackupType.php
app/Enums/BackupStatus.php
```

Example content:

```php
namespace App\Enums;

enum AttendanceStatusSlug: string
{
    case Present = 'present';
    case Late = 'late';
    case Permit = 'permit';
    case Sick = 'sick';
    case Absent = 'absent';
}
```

## 4. Auth And Permissions

### 4.1 Roles

Current MVP staff roles:

```text
admin-sekolah
guru-kelas
bk-walas
kepala-sekolah
```

Client brief also includes `wali-murid`. That role is roadmap because current MVP stores guardian contact data but does not implement parent login/portal yet. When added, every parent query must be scoped to the authenticated guardian's own child records only.

#### 4.1.1 Role Intent

| Role | Client intent | MVP status |
|---|---|---|
| Admin sekolah | Mengelola semua data | Implemented |
| Guru kelas | Input absensi, pelanggaran, catatan siswa | Implemented for attendance and violations; dedicated student note module is roadmap |
| Guru BK/Wali kelas | Validasi pelanggaran and pembinaan | Implemented for violation validation and attendance correction; pembinaan notes are roadmap |
| Kepala sekolah | Monitoring laporan | Implemented as view/report role |
| Wali murid | Melihat laporan anak | Roadmap; guardian data stored on students |

## 4.2 Middleware

Use default `auth` middleware and Spatie `permission` middleware.

Add aliases in `bootstrap/app.php` if Laravel version uses new middleware config:

```php
$middleware->alias([
    'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
    'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
    'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
]);
```

### 4.3 Policies

Create policies:

```text
app/Policies/StudentPolicy.php
app/Policies/TeacherPolicy.php
app/Policies/SchoolClassPolicy.php
app/Policies/StudentAttendancePolicy.php
app/Policies/TeacherAttendancePolicy.php
app/Policies/StudentViolationPolicy.php
app/Policies/ReportPolicy.php
app/Policies/BackupPolicy.php
```

Policy methods map to permissions.

Example:

```php
public function create(User $user): bool
{
    return $user->can('students.create');
}
```

## 4.4 Academic Calendar Permission

Add `academic-calendar.manage` for Admin Sekolah. This permission protects holiday CRUD and controls the Kalender Akademik navigation item.

## 5. Master Data Backend

### 5.1 Student

Files:

```text
app/Http/Controllers/Admin/StudentController.php
app/Http/Requests/MasterData/StoreStudentRequest.php
app/Http/Requests/MasterData/UpdateStudentRequest.php
app/Actions/MasterData/CreateStudentAction.php
app/Actions/MasterData/UpdateStudentAction.php
app/Actions/MasterData/DeleteStudentAction.php
app/Models/Student.php
```

Validation rules:

```php
return [
    'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')->ignore($this->student)],
    'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($this->student)],
    'full_name' => ['required', 'string', 'max:100'],
    'class_id' => ['required', 'uuid', Rule::exists('classes', 'id')->where('status', 'active')],
    'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    'guardian_name' => ['nullable', 'string', 'max:100'],
    'guardian_phone' => ['nullable', 'string', 'max:20'],
    'address' => ['nullable', 'string', 'max:2000'],
    'gender' => ['required', Rule::in(['male', 'female'])],
    'status' => ['required', Rule::in(['active', 'inactive'])],
];
```

Controller actions:

```text
index
create
store
edit
update
destroy
```

Query requirements:

- `index` supports filters: class, status, search.
- Pagination default 25.
- Search by NIS, NISN, full name.

### 5.2 Teacher

Files:

```text
app/Http/Controllers/Admin/TeacherController.php
app/Http/Requests/MasterData/StoreTeacherRequest.php
app/Http/Requests/MasterData/UpdateTeacherRequest.php
app/Actions/MasterData/CreateTeacherAction.php
app/Actions/MasterData/UpdateTeacherAction.php
app/Actions/MasterData/DeleteTeacherAction.php
app/Models/Teacher.php
```

Validation rules:

```php
return [
    'nip' => ['nullable', 'string', 'max:30', Rule::unique('teachers', 'nip')->ignore($this->teacher)],
    'full_name' => ['required', 'string', 'max:100'],
    'position' => ['required', 'string', 'max:100'],
    'phone' => ['nullable', 'string', 'max:20'],
    'status' => ['required', Rule::in(['active', 'inactive'])],
    'can_input_teacher_attendance' => ['boolean'],
];
```

### 5.3 Class

Files:

```text
app/Http/Controllers/Admin/SchoolClassController.php
app/Http/Requests/MasterData/StoreSchoolClassRequest.php
app/Http/Requests/MasterData/UpdateSchoolClassRequest.php
app/Models/SchoolClass.php
```

Validation rules:

```php
return [
    'academic_level_id' => ['required', 'uuid', Rule::exists('academic_levels', 'id')],
    'name' => [
        'required',
        'string',
        'max:50',
        Rule::unique('classes', 'name')
            ->where('academic_level_id', $this->input('academic_level_id'))
            ->ignore($this->route('class')?->id),
    ],
    'homeroom_teacher_id' => ['nullable', 'uuid', Rule::exists('teachers', 'id')->where('status', 'active')],
    'status' => ['required', Rule::in(['active', 'inactive'])],
    'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
];
```

Current class model rules:

- `academic_levels` stores level labels and numeric sorting values.
- `classes.name` stores section/room only, e.g. `A`, `B`, `Abu Bakar`.
- `SchoolClass::display_name` combines both for UI labels, e.g. `Kelas 7A` or `Kelas 7 Abu Bakar`.

## 6. Student Excel Import

Files:

```text
app/Http/Controllers/Admin/StudentImportController.php
app/Http/Controllers/Admin/StudentImportTemplateController.php
app/Http/Requests/Imports/ImportStudentsRequest.php
app/Imports/StudentsImport.php
app/Exports/StudentTemplateExport.php
app/Actions/Imports/ImportStudentsFromExcelAction.php
```

Template headers:

```text
nis
nisn
nama_lengkap
kelas
jenis_kelamin
nama_wali
no_hp_wali
alamat
status
```

Rules:

- `nis` required, unique.
- `nama_lengkap` required.
- `kelas` must match existing class display label, e.g. `Kelas 1A`; compact legacy label like `1A` is also accepted where it maps clearly.
- `jenis_kelamin` accepts `L`, `P`, `male`, `female`, `laki-laki`, `perempuan` and normalizes to `male`/`female`.
- `status` accepts `aktif`, `nonaktif`, `active`, `inactive`.
- Validate all rows before inserting any row.
- Return row-level errors.

Failure response shape:

```php
[
    'errors' => [
        ['row' => 4, 'field' => 'nis', 'message' => 'NIS sudah terdaftar.'],
        ['row' => 8, 'field' => 'kelas', 'message' => 'Kelas tidak ditemukan.'],
    ],
]
```

## 7. Attendance Backend

### 7.1 Student Attendance

Files:

```text
app/Http/Controllers/Attendance/StudentAttendanceController.php
app/Http/Controllers/Attendance/StudentAttendanceCorrectionController.php
app/Http/Requests/Attendance/SubmitStudentAttendanceRequest.php
app/Http/Requests/Attendance/CorrectStudentAttendanceRequest.php
app/Actions/Attendance/SubmitStudentAttendanceAction.php
app/Actions/Attendance/CorrectStudentAttendanceAction.php
app/Actions/Attendance/GetStudentAttendanceRecapAction.php
```

Submit request shape:

```php
[
    'class_id' => 'uuid',
    'date' => '2026-05-25',
    'items' => [
        ['student_id' => 'uuid', 'attendance_status_id' => 'uuid', 'note' => null],
    ],
]
```

Submit rules:

- date required and not future.
- class exists active.
- items must contain every active student in class exactly once.
- if `attendance_class_submissions` exists for class/date, reject with message.
- create rows and submission lock in one transaction.

### 7.1.1 QR Student Attendance

Files:

```text
app/Http/Controllers/Attendance/QrStudentAttendanceController.php
app/Services/QrAttendanceService.php
app/Models/QrAttendanceSession.php
```

Implemented M8 rules:

- Student QR payload is random token; only SHA-256 hash is stored on `students.qr_token_hash`.
- Staff creates 10-minute scan session per class/date/scan type (`arrival` or `departure`).
- Scan validates active student belongs to session class.
- Arrival scan sets `arrival_time` and `arrival_source = qr`; departure scan sets `departure_time` and `departure_source = qr`.
- Existing arrival/departure time is not overwritten by repeated scan.
- Late arrival after `school_settings.student_attendance_late_after` sets status `T` and appends automatic note when late status exists.

### 7.2 Teacher Attendance

Files:

```text
app/Http/Controllers/Attendance/TeacherAttendanceController.php
app/Http/Controllers/Attendance/TeacherAttendanceCorrectionController.php
app/Http/Requests/Attendance/SubmitTeacherAttendanceRequest.php
app/Http/Requests/Attendance/CorrectTeacherAttendanceRequest.php
app/Actions/Attendance/SubmitTeacherAttendanceAction.php
app/Actions/Attendance/CorrectTeacherAttendanceAction.php
app/Actions/Attendance/GetTeacherAttendanceRecapAction.php
```

Submit rules:

- date required and not future.
- items must contain every active teacher exactly once.
- duplicate date submission blocked unless correction route.
- teacher user can submit only if role allows and linked teacher has `can_input_teacher_attendance` or explicit permission.

## 8. Violations Backend

Files:

```text
app/Http/Controllers/Violations/ViolationTypeController.php
app/Http/Controllers/Violations/StudentViolationController.php
app/Http/Controllers/Violations/StudentViolationValidationController.php
app/Http/Requests/Violations/StoreViolationTypeRequest.php
app/Http/Requests/Violations/StoreStudentViolationRequest.php
app/Http/Requests/Violations/ValidateStudentViolationRequest.php
app/Actions/Violations/CreateStudentViolationAction.php
app/Actions/Violations/ValidateStudentViolationAction.php
app/Actions/Violations/RejectStudentViolationAction.php
app/Services/ViolationPointService.php
```

Create violation rules:

- student exists active.
- violation type exists active.
- date required, not future.
- active semester exists.
- note max 5000 chars.
- evidence image/PDF max 4 MB.
- points/category copied from violation type.
- status starts pending.

Validation rules:

- only pending violation can be validated/rejected.
- reject requires reason max 255 chars.
- validation stores validator ID and timestamp.

Point service:

```php
public function totalForStudentInSemester(Student $student, Semester $semester): int
{
    return (int) StudentViolation::query()
        ->where('student_id', $student->id)
        ->where('semester_id', $semester->id)
        ->where('status', 'validated')
        ->sum('points_snapshot');
}
```

## 9. Reports Backend

Files:

```text
app/Http/Controllers/Reports/StudentAttendanceReportController.php
app/Http/Controllers/Reports/TeacherAttendanceReportController.php
app/Http/Controllers/Reports/ViolationReportController.php
app/Http/Controllers/Reports/ParentCallLetterController.php
app/Actions/Reports/BuildStudentAttendanceReportDataAction.php
app/Actions/Reports/BuildTeacherAttendanceReportDataAction.php
app/Actions/Reports/BuildViolationReportDataAction.php
app/Services/PdfReportService.php
resources/views/pdf/student-attendance.blade.php
resources/views/pdf/teacher-attendance.blade.php
resources/views/pdf/violation-recap.blade.php
resources/views/pdf/parent-call-letter.blade.php
```

Rules:

- Controllers return Inertia for filter page and download for PDF.
- PDF uses Blade views, not Vue render.
- Query date range once per report.
- Include school settings and letterhead.
- Use paper A4 portrait unless table width requires landscape.

PDF download filename format:

```text
rekap-absensi-siswa-<kelas>-<YYYY-MM>.pdf
rekap-absensi-guru-<YYYY-MM>.pdf
rekap-pelanggaran-<YYYY-MM-DD>.pdf
surat-panggilan-<nis>-<YYYY-MM-DD>.pdf
```

## 10. Dashboard Backend

Files:

```text
app/Http/Controllers/Dashboard/DashboardController.php
app/Services/AttendanceSummaryService.php
app/Actions/Dashboard/GetDashboardDataAction.php
```

Dashboard data:

```php
[
    'studentAttendanceToday' => ['present' => 0, 'late' => 0, 'permit' => 0, 'sick' => 0, 'absent' => 0],
    'teacherAttendanceToday' => ['present' => 0, 'permit' => 0, 'sick' => 0, 'absent' => 0],
    'violationsTodayByCategory' => ['ringan' => 0, 'sedang' => 0, 'berat' => 0],
    'topViolationStudents' => [],
]
```

Rules:

- Use aggregate queries.
- No chart data beyond MVP widgets.

## 11. Backup Backend

Files:

```text
app/Http/Controllers/Backup/BackupController.php
app/Http/Controllers/Backup/DatabaseBackupController.php
app/Actions/Backup/CreateDatabaseBackupAction.php
app/Models/BackupLog.php
```

Security rules:

- Only `backup.download` permission.
- Use database credentials from Laravel config.
- Do not build shell command with unescaped input.
- Prefer Symfony Process if available.
- Store generated backup private.
- Stream file to browser.
- Log success/failure.

Command approach:

```php
use Symfony\Component\Process\Process;

$process = new Process([
    'mysqldump',
    '--host=' . $host,
    '--user=' . $user,
    '--password=' . $password,
    '--single-transaction',
    '--routines',
    '--triggers',
    $database,
]);
```

Do not pass user request fields into backup command.

## 12. Activity Logging

Files:

```text
app/Services/ActivityLogService.php
app/Models/ActivityLog.php
```

Method:

```php
public function log(string $action, string $description, ?Model $subject = null, array $properties = []): void
```

Rules:

- Call after successful DB write.
- Avoid sensitive data.
- Include IP and user agent.

Required actions:

```text
auth.login
auth.logout
students.create
students.update
students.delete
students.import
teachers.create
teachers.update
teachers.delete
attendance.students.submit
attendance.students.correct
attendance.teachers.submit
attendance.teachers.correct
violations.create
violations.validate
violations.reject
reports.download
backup.download
settings.update
```

## 13. Backend Testing

Use feature tests for behavior and authorization.

Minimum coverage:

- Unauthorized guest redirected to login.
- Wrong role receives 403.
- Valid role can perform action.
- Validation rejects invalid data.
- Database row created/updated correctly.
- Activity log created for key actions.

Run:

```bash
php artisan test
```

Expected:

```text
PASS  Tests\Feature\...
Tests:  all passed
```

## 14. M9 Positive Character Points Backend

M9 adds positive behavior tracking separate from violation points.

Files:

```text
app/Http/Controllers/CharacterPoints/CharacterPointTypeController.php
app/Http/Controllers/CharacterPoints/StudentCharacterPointController.php
app/Http/Requests/CharacterPoints/StoreCharacterPointTypeRequest.php
app/Http/Requests/CharacterPoints/UpdateCharacterPointTypeRequest.php
app/Http/Requests/CharacterPoints/StoreStudentCharacterPointRequest.php
app/Actions/CharacterPoints/CreateStudentCharacterPointAction.php
app/Services/CharacterPointService.php
app/Models/CharacterPointType.php
app/Models/StudentCharacterPoint.php
```

Rules:

- `character-points.view` can view point records and semester totals.
- `character-points.input` can create positive point records for active students.
- `character-points.manage-types` can manage positive point types.
- Positive points use the active semester.
- Each record snapshots class, category, and point value.
- Positive points do not reduce violation points or discipline thresholds.
- Printable combined character/discipline report remains future.

## 15. M10 Notifications, Charts, And Excel Backend

M10 adds local monitoring polish without external delivery providers.

Files:

```text
app/Http/Controllers/Notifications/SchoolNotificationController.php
app/Services/SchoolNotificationService.php
app/Services/DashboardChartService.php
app/Exports/Reports/StudentAttendanceExport.php
app/Exports/Reports/TeacherAttendanceExport.php
app/Exports/Reports/ViolationExport.php
app/Exports/Reports/CharacterPointExport.php
app/Models/SchoolNotification.php
```

Rules:

- `notifications.view` can view in-app notifications.
- Alpha attendance creates notifications for Admin/BK and linked guardians.
- Validated heavy violations notify Admin/BK/Kepala Sekolah and linked guardians.
- Violation threshold crossing notifies staff and linked guardians.
- Dashboard charts use lightweight aggregate/collection data, no external chart service.
- Excel exports reuse report filters and `reports.print` authorization.
- Email and official WhatsApp delivery remain future.

## 16. Post-MVP Backend Modules From Client Brief

Keep these backend modules out of current MVP unless stakeholder expands scope:

- `wali-murid` role with guardian-child authorization scopes — implemented in M6.
- WhatsApp `wa.me` manual handoff, message templates, single-send, broadcast prep, and `whatsapp_messages` history — implemented in M7. Official provider/API delivery integration remains future.
- QR attendance scanner with rotating token/session design and arrival/departure timestamps — implemented in M8. Phone camera device testing remains pending.
- Positive character point types, transactions, and semester totals — implemented in M9. Printable combined character/discipline report remains future.
- In-app notifications — implemented in M10. Optional email channel remains future.
- Excel report exports beyond current student import/template flow — implemented in M10 for attendance, violations, and character points.
- Advanced chart aggregation endpoints — lightweight dashboard chart summaries implemented in M10; heavier analytics remain future.

## 17. Backend Implementation Checklist

- [x] Install packages.
- [x] Create config and status validation conventions.
- [x] Create migrations/models/factories.
- [x] Create seeders.
- [x] Implement auth roles and policies.
- [x] Implement master data backend.
- [x] Implement import backend.
- [x] Implement attendance backend.
- [x] Implement violation backend.
- [x] Implement report backend.
- [x] Implement dashboard backend.
- [x] Implement backup backend.
- [x] Implement activity logs.
- [x] Add feature/unit tests.
- [x] Run full test suite.
- [x] Normalize class backend with `AcademicLevel`, class display accessor, scoped class validation, import label mapping, and migrated existing class data.

**Implementation note:** Backend MVP is complete through M5 local verification and current class normalization. Latest verified suite after class normalization: `54 passed`, `186 assertions`; targeted violation type CRUD test passes. Pint passed for earlier MVP state.

