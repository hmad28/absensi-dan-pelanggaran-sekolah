# ERD And Database Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Define complete database schema for Cahaya Sunnah MVP covering users, roles, master data, attendance, violations, reports, settings, files, and audit logs.

**Architecture:** Use MySQL 8 with Laravel Eloquent models and UUID primary keys for domain tables. Use Spatie Permission tables for roles/permissions and strict foreign keys for operational data integrity.

**Tech Stack:** MySQL 8, Laravel migrations, Eloquent, Spatie Permission, maatwebsite/excel, DomPDF.

---

## 1. Database Conventions

### 1.1 Primary Keys

Use UUID string primary keys for business/domain tables:

```php
$table->uuid('id')->primary();
```

Use package defaults for Spatie Permission tables unless customization required.

### 1.2 Timestamps

Every mutable domain table uses:

```php
$table->timestamps();
```

Use soft delete only where history must survive accidental deletion:

```php
$table->softDeletes();
```

Soft delete tables:

- `students`
- `teachers`
- `classes`
- `violation_types`
- `academic_calendar_holidays`
- `users`

Do not soft delete operational logs:

- `student_attendances`
- `teacher_attendances`
- `student_violations`
- `activity_logs`

### 1.3 Enum Storage

Use VARCHAR with application-level enum classes instead of MySQL enum for portability.

Examples:

- `status`: `active`, `inactive`
- `gender`: `male`, `female`
- `attendance_status`: `present`, `late`, `permit`, `sick`, `absent`
- `violation_status`: `pending`, `validated`, `rejected`

### 1.4 Indexing Rules

Create indexes for:

- All foreign keys.
- Report filters: date, month, semester, status.
- Unique business identifiers: NIS, NISN, NIP.
- Login email.

### 1.5 Upload Path Storage

Store relative storage path only, never absolute OS path.

Example:

```text
students/photos/2026/05/student-id.webp
violations/evidence/2026/05/violation-id.jpg
school/logo/logo.webp
```

## 2. Entity Relationship Overview

```mermaid
erDiagram
    users ||--o{ activity_logs : performs
    users ||--o{ student_attendances : submits
    users ||--o{ teacher_attendances : submits
    users ||--o{ student_violations : reports
    users ||--o{ student_violations : validates

    academic_levels ||--o{ classes : groups
    classes ||--o{ students : contains
    teachers ||--o{ classes : homeroom_for

    students ||--o{ student_attendances : has
    classes ||--o{ student_attendances : groups

    teachers ||--o{ teacher_attendances : has

    students ||--o{ student_violations : has
    violation_types ||--o{ student_violations : categorizes

    school_settings ||--o{ backup_logs : contextualizes
```

## 3. Tables

## 3.1 `users`

Purpose: authentication account for staff users.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | User ID |
| name | varchar(100) | not null | Display name |
| email | varchar(150) | unique, not null | Login identity |
| password | varchar(255) | not null | Hashed password |
| teacher_id | uuid | nullable FK teachers.id | Link user to teacher profile |
| status | varchar(20) | not null default `active` | active/inactive |
| last_login_at | timestamp | nullable | Login audit shortcut |
| email_verified_at | timestamp | nullable | Optional |
| remember_token | varchar(100) | nullable | Laravel default |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Indexes:

```sql
UNIQUE users_email_unique(email)
INDEX users_teacher_id_index(teacher_id)
INDEX users_status_index(status)
```

Rules:

- One teacher can have zero or one user account.
- Admin account may have null `teacher_id`.
- Inactive user cannot login.

## 3.2 Spatie Permission Tables

Use package migrations:

- `permissions`
- `roles`
- `model_has_permissions`
- `model_has_roles`
- `role_has_permissions`

Required roles:

```text
admin-sekolah
guru-kelas
bk-walas
kepala-sekolah
```

Required permissions:

```text
students.view
students.create
students.update
students.delete
students.import
teachers.view
teachers.create
teachers.update
teachers.delete
classes.manage
users.manage
settings.manage
attendance.students.input
attendance.students.correct
attendance.teachers.input
attendance.teachers.correct
violations.input
violations.validate
violations.manage-types
reports.view-all
reports.print
backup.download
activity-logs.view
```

## 3.3 `school_settings`

Purpose: school identity, letterhead, and app configuration.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Single-row settings |
| school_name | varchar(150) | not null | Example: SDIT Cahaya Sunnah |
| npsn | varchar(30) | nullable | Optional official code |
| address | text | nullable | Printed on reports |
| phone | varchar(30) | nullable | School phone |
| email | varchar(150) | nullable | School email |
| website | varchar(150) | nullable | Optional |
| principal_name | varchar(100) | nullable | Report signature |
| principal_nip | varchar(50) | nullable | Optional |
| logo_path | varchar(255) | nullable | Relative storage path |
| letterhead_footer | text | nullable | Optional report footer |
| active_semester_id | uuid | nullable FK semesters.id | Current semester |
| student_attendance_start_time | time | nullable | Optional student attendance start time |
| student_attendance_late_after | time | nullable | QR arrival after this time becomes late |
| student_attendance_departure_time | time | nullable | Optional default departure reference |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Rules:

- App keeps exactly one active settings record in MVP.
- If no logo uploaded, reports show text-only letterhead.

## 3.4 `academic_calendar_holidays`

Purpose: mark non-effective school dates so attendance does not count unscanned students as Alpha.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Holiday ID |
| date | date | unique, not null | Non-effective school date |
| name | varchar(150) | not null | Holiday/event name |
| description | text | nullable | Optional note |
| status | varchar(20) | default `active` | active/inactive |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Rules:

- Active holiday dates do not synthesize Alpha for missing student scans.
- QR student scan is rejected on active holiday dates.

## 3.5 `academic_years`

Purpose: group semesters and historical reports.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Academic year ID |
| name | varchar(20) | unique, not null | Example: 2026/2027 |
| starts_on | date | not null | Start date |
| ends_on | date | not null | End date |
| is_active | boolean | default false | Current academic year |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Rules:

- Only one academic year active.

## 3.5 `semesters`

Purpose: violation point accumulation period.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Semester ID |
| academic_year_id | uuid | FK academic_years.id | Parent academic year |
| name | varchar(20) | not null | ganjil/genap or semester 1/2 |
| starts_on | date | not null | Start date |
| ends_on | date | not null | End date |
| is_active | boolean | default false | Current semester |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
INDEX semesters_academic_year_id_index(academic_year_id)
INDEX semesters_is_active_index(is_active)
```

Rules:

- Only one semester active.
- Violation points are calculated by semester.

## 3.6 `academic_levels`

Purpose: master tingkat kelas agar label kelas konsisten dan sortable.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Academic level ID |
| name | varchar(50) | unique, not null | Example: Kelas 1, Kelas 7 |
| numeric_value | unsigned smallint | unique, not null | Example: 1, 7; used for sorting/logik |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Rules:

- `numeric_value` stores angka murni tingkat kelas.
- UI combines level and class section through `SchoolClass::display_name`.

## 3.7 `classes`

Purpose: school class master; stores room/group section under an academic level.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Class ID |
| academic_level_id | uuid | FK academic_levels.id | Tingkat kelas |
| name | varchar(50) | not null | Section/room only, e.g. A, B, Abu Bakar |
| homeroom_teacher_id | uuid | nullable FK teachers.id | Wali kelas |
| status | varchar(20) | default `active` | active/inactive |
| sort_order | unsigned int | default 0 | UI ordering |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Indexes:

```sql
UNIQUE classes_academic_level_id_name_unique(academic_level_id, name)
INDEX classes_status_index(status)
INDEX classes_homeroom_teacher_id_index(homeroom_teacher_id)
```

Rules:

- Inactive class cannot be selected for new students.
- Existing historical attendance still references inactive classes.
- `display_name` accessor returns labels like `Kelas 7A` or `Kelas 7 Abu Bakar`.

## 3.8 `students`

Purpose: student master data.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Student ID |
| nis | varchar(20) | unique, not null | Student internal ID |
| nisn | varchar(20) | unique nullable | National ID |
| full_name | varchar(100) | not null | Student name |
| class_id | uuid | FK classes.id | Current class |
| photo_path | varchar(255) | nullable | Relative storage path |
| qr_token_hash | varchar(64) | unique nullable | SHA-256 hash of current student QR token |
| guardian_name | varchar(100) | nullable | Parent/guardian |
| guardian_phone | varchar(20) | nullable | WhatsApp-ready later |
| address | text | nullable | Student address |
| gender | varchar(10) | not null | male/female |
| status | varchar(20) | default `active` | active/inactive |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Indexes:

```sql
UNIQUE students_nis_unique(nis)
UNIQUE students_nisn_unique(nisn)
UNIQUE students_qr_token_hash_unique(qr_token_hash)
INDEX students_class_id_status_index(class_id, status)
INDEX students_full_name_index(full_name)
```

Rules:

- `nis` cannot duplicate active or deleted row unless deleted row is permanently purged by developer.
- Inactive students are excluded from daily attendance input.
- Deleted students remain referenced by historical attendance and violation tables.

## 3.8 `teachers`

Purpose: teacher/staff master data.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Teacher ID |
| nip | varchar(30) | unique nullable | Optional for honorer |
| full_name | varchar(100) | not null | Teacher name |
| position | varchar(100) | not null | Wali kelas, guru mapel, BK |
| phone | varchar(20) | nullable | Optional |
| status | varchar(20) | default `active` | active/inactive |
| can_input_teacher_attendance | boolean | default false | Guru yang ditunjuk |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Indexes:

```sql
UNIQUE teachers_nip_unique(nip)
INDEX teachers_status_index(status)
INDEX teachers_can_input_teacher_attendance_index(can_input_teacher_attendance)
```

Rules:

- Teacher can be linked to user account.
- `can_input_teacher_attendance` grants teacher attendance input only if user also has role permission.

## 3.9 `attendance_statuses`

Purpose: configurable attendance status reference.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Status ID |
| code | varchar(5) | unique, not null | H, T, I, S, A |
| name | varchar(30) | not null | Hadir, Terlambat, Izin, Sakit, Alpha |
| slug | varchar(30) | unique, not null | present, late, permit, sick, absent |
| requires_note | boolean | default false | Late can require note |
| sort_order | unsigned int | default 0 | UI order |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Seed values:

| code | name | slug | requires_note |
|---|---|---|---|
| H | Hadir | present | false |
| T | Terlambat | late | false |
| I | Izin | permit | false |
| S | Sakit | sick | false |
| A | Alpha | absent | false |

## 3.10 `student_attendances`

Purpose: daily attendance record per student.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Attendance ID |
| student_id | uuid | FK students.id | Student |
| class_id | uuid | FK classes.id | Snapshot class |
| attendance_status_id | uuid | FK attendance_statuses.id | Status |
| date | date | not null | Attendance date |
| note | varchar(255) | nullable | Late/permit/sick note |
| arrival_time | timestamp | nullable | QR/manual arrival time |
| departure_time | timestamp | nullable | QR/manual departure time |
| arrival_source | varchar(20) | nullable | `qr` or `manual` |
| departure_source | varchar(20) | nullable | `qr` or `manual` |
| submitted_by | uuid | FK users.id | Creator |
| corrected_by | uuid | nullable FK users.id | Last corrector |
| corrected_at | timestamp | nullable | Last correction time |
| locked_at | timestamp | nullable | Submitted lock time |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
UNIQUE student_attendances_student_date_unique(student_id, date)
INDEX student_attendances_class_date_index(class_id, date)
INDEX student_attendances_status_date_index(attendance_status_id, date)
INDEX student_attendances_submitted_by_index(submitted_by)
```

Rules:

- One record per student per date.
- Class is stored as snapshot at time of attendance.
- Records created in bulk for all active students in class.
- Corrections update existing row, not create duplicate.

## 3.11 `attendance_class_submissions`

Purpose: lock class/date after student attendance submitted.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Submission ID |
| class_id | uuid | FK classes.id | Class |
| date | date | not null | Attendance date |
| submitted_by | uuid | FK users.id | Submitter |
| submitted_at | timestamp | not null | Submit time |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
UNIQUE attendance_class_submissions_class_date_unique(class_id, date)
```

Rules:

- If row exists for class/date, normal user cannot resubmit.
- Admin/BK correction uses existing rows.

## 3.12 `qr_attendance_sessions`

Purpose: short-lived QR scan session for one class/date/scan type.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Session ID |
| class_id | uuid | FK classes.id | Class being scanned |
| date | date | not null | Attendance date |
| scan_type | varchar(20) | not null | `arrival` or `departure` |
| token_hash | varchar(64) | unique | SHA-256 hash of raw session token |
| expires_at | timestamp | indexed | Session expiry, currently 10 minutes |
| created_by | uuid | FK users.id | Staff creating session |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
UNIQUE qr_attendance_sessions_token_hash_unique(token_hash)
INDEX qr_attendance_sessions_class_date_scan_type_index(class_id, date, scan_type)
INDEX qr_attendance_sessions_expires_at_index(expires_at)
```

Rules:

- Raw session token is shown only through flash after creation and is never stored directly.
- Expired or invalid sessions reject scans.
- Session scope prevents scanning a valid student token into wrong class/date/type.

## 3.13 `teacher_attendances`

Purpose: daily attendance record per teacher.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Attendance ID |
| teacher_id | uuid | FK teachers.id | Teacher |
| attendance_status_id | uuid | FK attendance_statuses.id | Status |
| date | date | not null | Attendance date |
| note | varchar(255) | nullable | Note |
| submitted_by | uuid | FK users.id | Creator |
| corrected_by | uuid | nullable FK users.id | Last corrector |
| corrected_at | timestamp | nullable | Last correction time |
| locked_at | timestamp | nullable | Submitted lock time |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
UNIQUE teacher_attendances_teacher_date_unique(teacher_id, date)
INDEX teacher_attendances_date_index(date)
INDEX teacher_attendances_status_date_index(attendance_status_id, date)
```

Rules:

- One record per teacher per date.
- Inactive teachers excluded from default input.

## 3.13 `teacher_attendance_submissions`

Purpose: lock teacher attendance date after submission.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Submission ID |
| date | date | unique, not null | Teacher attendance date |
| submitted_by | uuid | FK users.id | Submitter |
| submitted_at | timestamp | not null | Submit time |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Rules:

- If row exists for date, normal user cannot resubmit.
- Admin correction updates existing rows.

## 3.14 `violation_types`

Purpose: master list of violation categories and point values.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Violation type ID |
| category | varchar(30) | not null | ringan/sedang/berat |
| name | varchar(150) | not null | Violation description |
| points | unsigned smallint | not null | Point value |
| status | varchar(20) | default `active` | active/inactive |
| sort_order | unsigned int | default 0 | UI ordering |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Indexes:

```sql
INDEX violation_types_category_status_index(category, status)
```

Rules:

- Points must be between 1 and 100.
- Existing student violation stores point snapshot; later edits do not rewrite history.

Seed examples:

| category | name | points |
|---|---|---:|
| ringan | Tidak memakai atribut sekolah | 5 |
| ringan | Terlambat masuk kelas | 10 |
| ringan | Tidak mengerjakan tugas/PR | 10 |
| ringan | Berkata kasar | 15 |
| sedang | Membolos pelajaran | 25 |
| sedang | Merusak fasilitas sekolah | 35 |
| berat | Berkelahi | 50 |
| berat | Membawa senjata tajam | 75 |

## 3.15 `student_violations`

Purpose: violation record and validation workflow.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Violation ID |
| student_id | uuid | FK students.id | Student |
| class_id | uuid | FK classes.id | Snapshot class |
| violation_type_id | uuid | FK violation_types.id | Type |
| semester_id | uuid | FK semesters.id | Accumulation period |
| date | date | not null | Incident date |
| category_snapshot | varchar(30) | not null | Copied from type |
| points_snapshot | unsigned smallint | not null | Copied from type |
| note | text | nullable | Incident notes |
| evidence_path | varchar(255) | nullable | Relative storage path |
| status | varchar(20) | default `pending` | pending/validated/rejected |
| reported_by | uuid | FK users.id | Inputter |
| validated_by | uuid | nullable FK users.id | Validator |
| validated_at | timestamp | nullable | Validation time |
| rejection_reason | varchar(255) | nullable | Required when rejected |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
INDEX student_violations_student_semester_status_index(student_id, semester_id, status)
INDEX student_violations_class_date_index(class_id, date)
INDEX student_violations_status_index(status)
INDEX student_violations_type_index(violation_type_id)
```

Rules:

- Only `validated` records count toward total points.
- Rejected records require `rejection_reason`.
- `points_snapshot` never changes after creation.
- Class snapshot allows historical report after student changes class.

## 3.16 `violation_thresholds`

Purpose: configurable thresholds and labels.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Threshold ID |
| points | unsigned smallint | unique, not null | Minimum total |
| label | varchar(100) | not null | Display label |
| description | text | nullable | Recommended action |
| sort_order | unsigned int | default 0 | UI ordering |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Seed values:

| points | label |
|---:|---|
| 25 | Peringatan Pertama |
| 50 | Pemanggilan Orang Tua |
| 75 | Pembinaan Khusus oleh BK |
| 100 | Tindakan Lanjutan Sekolah |

## 3.17 `character_point_types`

Purpose: master list of positive behavior categories and point values.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Character point type ID |
| category | varchar(30) | not null | akhlak/ibadah/kedisiplinan/sosial/akademik |
| name | varchar(150) | not null | Positive behavior description |
| points | unsigned smallint | not null | Positive point value |
| status | varchar(20) | default `active` | active/inactive |
| sort_order | unsigned int | default 0 | UI ordering |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |
| deleted_at | timestamp | nullable | Soft delete |

Rules:

- Existing student character point records store point snapshot; later edits do not rewrite history.
- Positive points are tracked separately and do not reduce violation points automatically.

## 3.18 `student_character_points`

Purpose: positive behavior point record per student.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Character point record ID |
| student_id | uuid | FK students.id | Student |
| class_id | uuid | FK classes.id | Snapshot class |
| character_point_type_id | uuid | FK character_point_types.id | Type |
| semester_id | uuid | FK semesters.id | Accumulation period |
| date | date | not null | Behavior date |
| category_snapshot | varchar(30) | not null | Copied from type |
| points_snapshot | unsigned smallint | not null | Copied from type |
| note | text | nullable | Optional note |
| recorded_by | uuid | FK users.id | Inputter |
| created_at | timestamp | not null | Laravel default |
| updated_at | timestamp | not null | Laravel default |

Indexes:

```sql
INDEX student_character_points_student_semester_index(student_id, semester_id)
INDEX student_character_points_class_date_index(class_id, date)
INDEX student_character_points_type_index(character_point_type_id)
```

Rules:

- Every record counts toward positive semester total immediately after input.
- `points_snapshot` never changes after creation.
- Class snapshot allows historical report after student changes class.

## 3.19 `school_notifications`

Purpose: in-app notification center for Alpha attendance, heavy violations, threshold crossing, and recap readiness.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Notification ID |
| type | varchar(50) | not null | attendance_absent/heavy_violation/violation_threshold/monthly_recap |
| title | varchar(255) | not null | Short title |
| message | text | not null | Notification body |
| student_id | uuid | nullable FK students.id | Related student |
| class_id | uuid | nullable FK classes.id | Related class |
| target_role | varchar(50) | nullable | Staff role target |
| target_user_id | uuid | nullable FK users.id | Direct user/guardian target |
| read_at | timestamp | nullable | Mark-read time |
| created_by | uuid | nullable FK users.id | Creator/system user |
| created_at | timestamp | not null | Created time |
| updated_at | timestamp | not null | Updated time |

Indexes:

```sql
INDEX school_notifications_type_index(type)
INDEX school_notifications_target_user_read_index(target_user_id, read_at)
INDEX school_notifications_target_role_read_index(target_role, read_at)
INDEX school_notifications_student_index(student_id)
```

Rules:

- Notifications are in-app only in M10.
- Staff visibility is role-scoped; guardian visibility is direct/linked-child scoped.
- Duplicate trigger rows should be avoided for same event target.

## 3.20 `activity_logs`

Purpose: audit trail for important actions.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Log ID |
| user_id | uuid | nullable FK users.id | Null for system actions |
| action | varchar(100) | not null | login, students.create, backup.download |
| subject_type | varchar(150) | nullable | Model class or domain |
| subject_id | uuid | nullable | Related row ID |
| description | varchar(255) | not null | Human-readable summary |
| properties | json | nullable | Metadata |
| ip_address | varchar(45) | nullable | IPv4/IPv6 |
| user_agent | varchar(255) | nullable | Browser |
| created_at | timestamp | not null | Log timestamp |

Indexes:

```sql
INDEX activity_logs_user_created_index(user_id, created_at)
INDEX activity_logs_action_created_index(action, created_at)
INDEX activity_logs_subject_index(subject_type, subject_id)
```

Rules:

- No update/delete for logs from app UI.
- Do not store password, token, or full uploaded file contents in properties.

## 3.21 `backup_logs`

Purpose: track generated backups.

Columns:

| Column | Type | Constraints | Notes |
|---|---|---|---|
| id | uuid | primary | Backup log ID |
| requested_by | uuid | FK users.id | Admin |
| type | varchar(20) | not null | database/files/full |
| file_name | varchar(255) | not null | Download file |
| file_size_bytes | unsigned bigint | nullable | Size when known |
| status | varchar(20) | not null | succeeded/failed |
| error_message | text | nullable | Internal failure summary |
| created_at | timestamp | not null | Timestamp |

Indexes:

```sql
INDEX backup_logs_requested_by_created_index(requested_by, created_at)
INDEX backup_logs_status_created_index(status, created_at)
```

## 4. Eloquent Models

Create models:

```text
app/Models/User.php
app/Models/SchoolSetting.php
app/Models/AcademicYear.php
app/Models/Semester.php
app/Models/AcademicLevel.php
app/Models/SchoolClass.php
app/Models/Student.php
app/Models/Teacher.php
app/Models/AttendanceStatus.php
app/Models/StudentAttendance.php
app/Models/AttendanceClassSubmission.php
app/Models/TeacherAttendance.php
app/Models/TeacherAttendanceSubmission.php
app/Models/ViolationType.php
app/Models/StudentViolation.php
app/Models/ViolationThreshold.php
app/Models/ActivityLog.php
app/Models/BackupLog.php
```

Use `SchoolClass` model name because `Class` is reserved.

## 5. Model Relationships

### 5.1 User

```php
public function teacher(): BelongsTo
{
    return $this->belongsTo(Teacher::class);
}

public function activityLogs(): HasMany
{
    return $this->hasMany(ActivityLog::class);
}
```

### 5.2 Student

```php
public function class(): BelongsTo
{
    return $this->belongsTo(SchoolClass::class, 'class_id');
}

public function attendances(): HasMany
{
    return $this->hasMany(StudentAttendance::class);
}

public function violations(): HasMany
{
    return $this->hasMany(StudentViolation::class);
}
```

### 5.3 Teacher

```php
public function user(): HasOne
{
    return $this->hasOne(User::class);
}

public function homeroomClasses(): HasMany
{
    return $this->hasMany(SchoolClass::class, 'homeroom_teacher_id');
}

public function attendances(): HasMany
{
    return $this->hasMany(TeacherAttendance::class);
}
```

### 5.4 StudentViolation

```php
public function countedInPointTotal(): bool
{
    return $this->status === 'validated';
}
```

## 6. Migration Order

Create migrations in this order:

1. Laravel users table update for UUID/status/teacher relation.
2. Spatie Permission package migrations.
3. `academic_years`.
4. `semesters`.
5. `school_settings`.
6. `teachers`.
7. `academic_levels`.
8. `classes`.
9. Add teacher FK on users after teachers exists.
10. `students`.
10. `attendance_statuses`.
11. `student_attendances`.
12. `attendance_class_submissions`.
13. `teacher_attendances`.
14. `teacher_attendance_submissions`.
15. `violation_types`.
16. `violation_thresholds`.
17. `student_violations`.
18. `activity_logs`.
19. `backup_logs`.

## 7. Seeders

Create seeders:

```text
database/seeders/RolePermissionSeeder.php
database/seeders/AttendanceStatusSeeder.php
database/seeders/ViolationTypeSeeder.php
database/seeders/ViolationThresholdSeeder.php
database/seeders/AcademicYearSeeder.php
database/seeders/SchoolSettingSeeder.php
database/seeders/AdminUserSeeder.php
```

Default admin:

```text
email: admin@cahayasunnah.local
password: ChangeMe123!
role: admin-sekolah
```

Force password change later can be v1.1. MVP handover SOP must instruct admin to change password immediately.

## 8. Data Integrity Rules

- Attendance date cannot be future date except Admin correction if stakeholder approves; MVP blocks future dates.
- Student attendance submit requires active semester exists.
- Violation submit requires active semester exists.
- Student with inactive class cannot be active.
- Deleting class blocked if active students exist.
- Deleting teacher blocked if linked to active user or homeroom class; admin must reassign first.
- Deleting violation type soft-deletes only; historical violations remain valid.

## 9. Report Query Requirements

### Student Attendance Monthly Report

Input:

```text
class_id
month: YYYY-MM
```

Query requirements:

- Load class with active/included students.
- Load attendance rows for date range in one query.
- Group by student and date in PHP.
- Count H/T/I/S/A per student.

### Teacher Attendance Monthly Report

Input:

```text
month: YYYY-MM
```

Query requirements:

- Load active teachers.
- Load attendance rows for date range in one query.
- Group by teacher and date in PHP.

### Violation Recap Report

Input combinations:

```text
semester_id
class_id optional
student_id optional
status default validated
```

Query requirements:

- Filter validated records for point total.
- Include pending/rejected only when report type explicitly asks audit history.

## 10. Implementation Checklist

- [x] Create migrations for implemented MVP schema.
- [x] Create Eloquent models with relationships.
- [x] Use validated status strings in requests/actions/models.
- [x] Add seeders for roles, statuses, violation defaults, thresholds, school settings, admin, and demo role users.
- [x] Run Docker MySQL migrations and seeders.
- [x] Verify constraints and behavior through feature/unit tests.
- [x] Add indexes required by implemented queries.
- [x] Create factories for tests: StudentFactory, TeacherFactory, AcademicLevelFactory, SchoolClassFactory, StudentAttendanceFactory, TeacherAttendanceFactory, StudentViolationFactory.
- [x] Normalize classes with `academic_levels`, `classes.academic_level_id`, and `SchoolClass::display_name`.

**Implementation note:** ERD is implemented for MVP M0-M5 plus class normalization. No separate enum/value-object layer was added; validation and action logic constrain status strings directly.

