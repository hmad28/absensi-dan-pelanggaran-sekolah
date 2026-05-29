# Project Structure Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Define Laravel project structure for Cahaya Sunnah MVP so backend, frontend, tests, Docker, and docs stay easy to navigate.

**Architecture:** Use Laravel feature-based organization under `app/` for business actions and `resources/js/Pages` for Inertia screens. Keep controllers thin, put domain workflows in Actions/Services, keep validation in Form Requests, and keep UI components reusable but not over-abstracted.

**Tech Stack:** Laravel 13, Inertia, Vue 3, TypeScript, Tailwind CSS, PHPUnit, Docker Compose, PHP 8.4-FPM, Nginx, MySQL 8.4.

---

## 1. Repository Root

Expected root after bootstrap:

```text
project-cahaya-sunnah/
├── app/
├── bootstrap/
├── config/
├── database/
├── docker/
├── docs/
├── public/
├── resources/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
├── composer.lock
├── docker-compose.yml
├── package.json
├── package-lock.json
├── phpunit.xml
├── README.md
└── vite.config.ts
```

Existing reference folder stays separate:

```text
absensi-sekolah-qr-code-master/
```

Do not mix CodeIgniter source into Laravel app.

## 2. Documentation Structure

```text
docs/
├── plans/
│   ├── 01-project-scope.md
│   ├── 02-erd-database.md
│   ├── 03-project-structure.md
│   ├── 04-development-plan.md
│   ├── 05-backend-plan.md
│   ├── 06-frontend-plan.md
│   └── 07-deployment-plan.md
├── handover/
│   ├── admin-guide.md
│   ├── backup-restore-sop.md
│   └── deployment-checklist.md
└── decisions/
    └── 0001-use-laravel-inertia-monolith.md
```

Create handover docs near end of project, not at bootstrap unless needed.

## 3. Backend App Structure

```text
app/
├── Actions/
│   ├── Attendance/
│   ├── Backup/
│   ├── Imports/
│   ├── Reports/
│   └── Violations/
├── Enums/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   ├── Attendance/
│   │   ├── Auth/
│   │   ├── Dashboard/
│   │   ├── Reports/
│   │   └── Violations/
│   ├── Middleware/
│   ├── Requests/
│   │   ├── Attendance/
│   │   ├── Imports/
│   │   ├── MasterData/
│   │   ├── Reports/
│   │   ├── Settings/
│   │   └── Violations/
│   └── Resources/
├── Imports/
├── Models/
├── Policies/
├── Services/
│   ├── ActivityLogService.php
│   ├── AttendanceSummaryService.php
│   ├── FileUploadService.php
│   ├── PdfReportService.php
│   └── SemesterService.php
└── Support/
```

## 4. Backend File Responsibilities

### 4.1 Controllers

Controllers only:

- Authorize request.
- Call Form Request validation.
- Call Action/Service.
- Return Inertia page, redirect, JSON, or download.

Controllers must not contain:

- Large query logic.
- PDF layout decisions.
- Excel parsing loops.
- Backup shell command construction.
- Violation point calculation.

### 4.2 Actions

Actions are one workflow per class.

Examples:

```text
app/Actions/Attendance/SubmitStudentAttendanceAction.php
app/Actions/Attendance/CorrectStudentAttendanceAction.php
app/Actions/Attendance/SubmitTeacherAttendanceAction.php
app/Actions/Violations/CreateStudentViolationAction.php
app/Actions/Violations/ValidateStudentViolationAction.php
app/Actions/Imports/ImportStudentsFromExcelAction.php
app/Actions/Backup/CreateDatabaseBackupAction.php
app/Actions/Reports/BuildStudentAttendanceReportDataAction.php
```

Action rules:

- Public method name: `handle`.
- Return explicit data object/array/model.
- Use database transactions for multi-row writes.
- Write activity log inside same transaction when possible.

### 4.3 Form Requests

One request per write operation.

Examples:

```text
app/Http/Requests/MasterData/StoreStudentRequest.php
app/Http/Requests/MasterData/UpdateStudentRequest.php
app/Http/Requests/Attendance/SubmitStudentAttendanceRequest.php
app/Http/Requests/Violations/StoreStudentViolationRequest.php
app/Http/Requests/Violations/ValidateStudentViolationRequest.php
```

Request rules:

- Authorization can use permissions.
- Validation messages in Indonesian.
- Never trust IDs from frontend; validate `exists` and scope.

### 4.4 Services

Services hold reusable domain functions used by multiple actions/controllers.

Required services:

```text
ActivityLogService.php
AttendanceSummaryService.php
FileUploadService.php
PdfReportService.php
SemesterService.php
```

### 4.5 Enums

Use PHP backed enums:

```text
app/Enums/UserStatus.php
app/Enums/StudentStatus.php
app/Enums/TeacherStatus.php
app/Enums/Gender.php
app/Enums/AttendanceStatusSlug.php
app/Enums/ViolationStatus.php
app/Enums/ViolationCategory.php
app/Enums/BackupType.php
app/Enums/BackupStatus.php
```

Example:

```php
namespace App\Enums;

enum ViolationStatus: string
{
    case Pending = 'pending';
    case Validated = 'validated';
    case Rejected = 'rejected';
}
```

## 5. Frontend Structure

```text
resources/js/
├── app.ts
├── bootstrap.ts
├── Components/
│   ├── App/
│   ├── Attendance/
│   ├── Dashboard/
│   ├── Forms/
│   ├── Reports/
│   ├── Tables/
│   └── ui/
├── Layouts/
│   ├── AuthLayout.vue
│   └── AppLayout.vue
├── lib/
│   ├── format.ts
│   ├── permissions.ts
│   └── routes.ts
├── Pages/
│   ├── Auth/
│   ├── Dashboard/
│   ├── Students/
│   ├── Teachers/
│   ├── Classes/
│   ├── Attendance/
│   ├── Violations/
│   ├── Reports/
│   ├── Settings/
│   ├── Users/
│   └── Backup/
└── types/
    ├── attendance.ts
    ├── auth.ts
    ├── pagination.ts
    ├── reports.ts
    ├── school.ts
    ├── students.ts
    ├── teachers.ts
    └── violations.ts
```

## 6. Frontend File Responsibilities

### 6.1 Pages

Pages map to routes and compose components.

Examples:

```text
resources/js/Pages/Students/Index.vue
resources/js/Pages/Students/Create.vue
resources/js/Pages/Students/Edit.vue
resources/js/Pages/Students/Import.vue
resources/js/Pages/Attendance/Students/Index.vue
resources/js/Pages/Attendance/Students/Recap.vue
resources/js/Pages/Violations/Pending.vue
resources/js/Pages/Reports/StudentAttendance.vue
```

Pages can:

- Receive Inertia props.
- Own form state for that page.
- Call router/form submit.

Pages should not:

- Reimplement table primitives.
- Hardcode permission logic repeatedly.
- Contain PDF generation logic.

### 6.2 Components

Reusable components:

```text
Components/App/Sidebar.vue
Components/App/Topbar.vue
Components/App/PageHeader.vue
Components/App/PermissionGate.vue
Components/Forms/FormError.vue
Components/Forms/FieldLabel.vue
Components/Tables/DataTable.vue
Components/Attendance/AttendanceStatusSelect.vue
Components/Attendance/StudentAttendanceGrid.vue
Components/Reports/ReportFilterBar.vue
```

Component rules:

- Keep props explicit.
- Emit clear events.
- Avoid global stores unless repeated shared state needs it.
- Prefer page-level form state.

### 6.3 Types

Define API/Inertia prop types once.

Example:

```ts
export type Student = {
  id: string
  nis: string
  nisn: string | null
  full_name: string
  class_id: string
  class_name: string
  gender: 'male' | 'female'
  guardian_name: string | null
  guardian_phone: string | null
  status: 'active' | 'inactive'
  photo_url: string | null
}
```

## 7. Routes Structure

Use web routes only for MVP.

```text
routes/
├── web.php
└── auth.php
```

Route groups in `web.php`:

```php
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('students', StudentController::class);
    Route::get('students-import', [StudentImportController::class, 'create'])->name('students.import.create');
    Route::post('students-import', [StudentImportController::class, 'store'])->name('students.import.store');
    Route::get('students-import/template', [StudentImportTemplateController::class, 'download'])->name('students.import.template');

    Route::resource('teachers', TeacherController::class);
    Route::resource('classes', SchoolClassController::class)->parameters(['classes' => 'schoolClass']);

    Route::get('attendance/students', [StudentAttendanceController::class, 'index'])->name('attendance.students.index');
    Route::post('attendance/students', [StudentAttendanceController::class, 'store'])->name('attendance.students.store');
    Route::put('attendance/students/{studentAttendance}', [StudentAttendanceCorrectionController::class, 'update'])->name('attendance.students.correct');

    Route::get('attendance/teachers', [TeacherAttendanceController::class, 'index'])->name('attendance.teachers.index');
    Route::post('attendance/teachers', [TeacherAttendanceController::class, 'store'])->name('attendance.teachers.store');

    Route::resource('violation-types', ViolationTypeController::class);
    Route::resource('violations', StudentViolationController::class);
    Route::post('violations/{studentViolation}/validate', [StudentViolationValidationController::class, 'validate'])->name('violations.validate');
    Route::post('violations/{studentViolation}/reject', [StudentViolationValidationController::class, 'reject'])->name('violations.reject');

    Route::get('reports/student-attendance', [StudentAttendanceReportController::class, 'index'])->name('reports.student-attendance.index');
    Route::post('reports/student-attendance/pdf', [StudentAttendanceReportController::class, 'pdf'])->name('reports.student-attendance.pdf');

    Route::get('settings/school', [SchoolSettingController::class, 'edit'])->name('settings.school.edit');
    Route::put('settings/school', [SchoolSettingController::class, 'update'])->name('settings.school.update');

    Route::resource('users', UserController::class);
    Route::get('backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('backup/database', [DatabaseBackupController::class, 'store'])->name('backup.database.store');
});
```

## 8. Test Structure

```text
tests/
├── Feature/
│   ├── Auth/
│   ├── MasterData/
│   ├── Attendance/
│   ├── Violations/
│   ├── Reports/
│   ├── Settings/
│   └── Backup/
├── Unit/
│   ├── Actions/
│   ├── Enums/
│   └── Services/
└── TestCase.php
```

Feature tests required:

```text
StudentsTest.php
StudentImportTest.php
TeachersTest.php
StudentAttendanceTest.php
TeacherAttendanceTest.php
StudentViolationTest.php
ViolationValidationTest.php
ReportsAuthorizationTest.php
BackupAuthorizationTest.php
```

## 9. Storage Structure

```text
storage/app/
├── private/
│   └── backups/
├── public/
│   ├── school/
│   │   └── logo/
│   ├── students/
│   │   └── photos/
│   └── violations/
│       └── evidence/
└── imports/
    └── failed-rows/
```

Rules:

- Public files require `php artisan storage:link`.
- Backup files stored private, streamed to admin, then optionally deleted.
- Import failed row reports can be stored short-term or generated in session.

## 10. Config Structure

Create app-specific config:

```text
config/cahaya.php
```

Content:

```php
return [
    'default_admin_email' => env('DEFAULT_ADMIN_EMAIL', 'admin@cahayasunnah.local'),
    'backup_disk' => env('BACKUP_DISK', 'local'),
    'max_student_photo_kb' => 2048,
    'max_violation_evidence_kb' => 4096,
    'allowed_image_mimes' => ['jpg', 'jpeg', 'png', 'webp'],
    'school_timezone' => env('APP_TIMEZONE', 'Asia/Jakarta'),
];
```

## 11. Docker Structure

```text
docker/
├── app/
│   └── Dockerfile
├── nginx/
│   └── default.conf
├── mysql/
│   └── init/
└── cloudflared/
    └── README.md
```

Root files:

```text
docker-compose.yml
docker-compose.override.yml
.env.example
```

## 12. Naming Rules

### 12.1 Backend

- Model: singular PascalCase, `Student`, `Teacher`, `SchoolClass`.
- Controller: singular resource + `Controller`, `StudentController`.
- Action: verb phrase + `Action`, `SubmitStudentAttendanceAction`.
- Request: verb resource + `Request`, `StoreStudentRequest`.
- Policy: model + `Policy`, `StudentPolicy`.

### 12.2 Frontend

- Page: PascalCase Vue SFC.
- Components: PascalCase Vue SFC.
- Types: lower-case domain files.
- Props: camelCase.
- Route names: Laravel dotted names.

## 13. Implementation Checklist

- [x] Bootstrap Laravel project at repository root, not inside CodeIgniter reference folder.
- [x] Create docs folders shown above.
- [x] Create backend directories under `app/`.
- [x] Create frontend directories under `resources/js/`.
- [x] Create Docker directories under `docker/`.
- [x] Create `config/cahaya.php`.
- [x] Keep legacy CodeIgniter folder untouched as reference only.
- [x] Add ignore/runtime storage guidance through Laravel defaults and handover docs.

**Implementation note:** Project root contains the Laravel/Inertia app. Legacy `absensi-sekolah-qr-code-master` remains reference-only and is excluded from Pint checks.

