# Development Plan Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Deliver Cahaya Sunnah MVP in 5 weekly milestones with testable increments after each milestone.

**Architecture:** Build vertical slices: foundation, master data, attendance, violations, reports/backup, then hardening/deployment. Every milestone ends with working UI, seeded demo data, automated tests, and manual browser verification.

**Tech Stack:** Laravel, Inertia, Vue 3, TypeScript, MySQL 8, Docker Compose, Pest/PHPUnit, DomPDF, maatwebsite/excel.

***

## 1. Delivery Principles

1. Build MVP only; v2 features stay out.

2. Prefer boring Laravel conventions.

3. Keep controllers thin and tested through feature tests.

4. Use database transactions for multi-row writes.

5. Seed demo data early for browser testing.

6. Run app in browser before calling UI work done.

7. Commit at least once per completed task group when repository is initialized.

8. Security defaults stay on: CSRF, auth middleware, permissions, validation.

## 2. Milestone Overview

| Milestone | Duration | Deliverable                                                |
| --------- | -------- | ---------------------------------------------------------- |
| M0        | 1-2 days | Project bootstrap, Docker, auth skeleton                   |
| M1        | Week 1   | Auth, roles, settings, classes, students, teachers         |
| M2        | Week 2   | Student and teacher attendance                             |
| M3        | Week 3   | Violations and point accumulation                          |
| M4        | Week 4   | Reports, PDF, dashboard, backup                            |
| M5        | Week 5   | Testing, polish, deploy to school PC, handover             |
| M6        | Future   | Wali Murid access and child-only report portal             |
| M7        | Local    | WhatsApp `wa.me` handoff, templates, broadcast prep, sent history |
| M8        | Local    | QR attendance scanner, arrival/departure time, lateness timestamps |
| M9        | Local    | Poin Karakter input, point types, semester totals          |
| M10       | Local    | In-app notifications, dashboard charts, Excel exports, dark mode polish |

## 2.1 Client Brief Roadmap After MVP

M0-M5 deliver the staff MVP. M6-M10 implement client-brief roadmap work locally for pilot readiness; external-provider features still stay out until school confirms credentials and UAT scope.

## 3. M0: Bootstrap Foundation

### Goal

Laravel app runs locally through Docker and browser shows login page.

### Tasks

* [x] Create Laravel project at `C:\Projects\project-cahaya-sunnah` root.

* [x] Install Breeze/Inertia Vue starter kit.

* [x] Configure PHP 8.4 app container, Nginx, MySQL 8.4, Redis standby.

* [x] Configure `.env.example` for local Docker.

* [x] Install base packages:

  * `spatie/laravel-permission`

  * `maatwebsite/excel`

  * `barryvdh/laravel-dompdf`

* [x] Configure timezone `Asia/Jakarta`.

* [x] Create `config/cahaya.php`.

* [x] Run first migration.

* [x] Open app in browser and login page renders.

**M0 verification note:** Laravel tests pass with SQLite (`25 passed`). Login page verified locally at `http://127.0.0.1:8010/login`. Docker Compose build/run verified with PHP 8.4 app container, MySQL 8.4 database container, Redis standby, and Nginx. Docker MySQL migrations ran successfully. Docker test URL is `http://localhost:8011/login` because local port `8000` is occupied by another service.

### Commands

```powershell
docker compose up -d --build
docker compose exec app composer install
docker compose exec app npm install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate
docker compose exec app npm run dev
```

### Acceptance

* `http://localhost:8011` opens in current dev setup. For school-PC production, use `WEB_PORT=8000` and open `http://<PC-IP>:8000`.

* Login page visible.

* MySQL connection works.

* `php artisan test` runs with no framework errors.

## 4. M1: Auth, Roles, Master Data

### Goal

Admin can login and manage base school data.

### Backend Scope

* Roles and permissions.

* User management.

* School settings.

* Academic year and semester seed.

* Class CRUD.

* Student CRUD.

* Teacher CRUD.

* Student Excel import + template download.

* Activity logs for create/update/delete/import/login.

### Frontend Scope

* App layout with sidebar and topbar.

* Dashboard placeholder.

* User management pages.

* School settings page.

* Class list/create/edit.

* Student list/create/edit/import.

* Teacher list/create/edit.

### Tasks

* [x] Create database migrations from `docs/plans/02-erd-database.md` for M1 tables.
* [x] Create models and factories.
* [x] Create RolePermissionSeeder and AdminUserSeeder.
* [x] Create policies for User, Student, Teacher, SchoolClass, SchoolSetting.
* [x] Implement AppLayout and role-aware sidebar.
* [x] Implement school settings edit/update.
* [x] Implement class CRUD.
* [x] Implement student CRUD.
* [x] Implement teacher CRUD.
* [x] Implement student Excel template export.
* [x] Implement student Excel import with row validation.
* [x] Add feature tests for permissions and CRUD.
* [x] Browser-test CRUD and import flow.

**M1 verification note:** Automated tests passed (`31 passed`) at initial milestone completion, then current regression after later schema/UX work passed (`54 passed`, `186 assertions`). Frontend production build passed. User browser-tested M1 CRUD/import flow and confirmed UI works. Docker-on-Windows performance issue was caused by dependency-heavy `vendor`/`node_modules` bind mounts; fixed by moving those paths to Docker named volumes. Login timing improved from `15.08s` to `1.77s`; PHP autoload improved from `4.18s` to `0.035s`. Later refactor normalized classes with `academic_levels` and `display_name`, and master data lists now open dedicated detail/edit pages on row/card click.

### M1 Tests

Required feature tests:

```text
tests/Feature/MasterData/StudentCrudTest.php
tests/Feature/MasterData/TeacherCrudTest.php
tests/Feature/MasterData/ClassCrudTest.php
tests/Feature/MasterData/StudentImportTest.php
tests/Feature/Auth/RolePermissionTest.php
tests/Feature/Settings/SchoolSettingTest.php
```

### Acceptance

* Admin can manage all master data.

* Guru cannot access student create/update/delete routes.

* Excel template downloads.

* Invalid Excel import shows row errors.

* Valid Excel import creates students.

* Activity log records master data actions.

## 5. M2: Attendance

### Goal

Guru/Admin/BK can submit and review attendance for students and teachers.

### Backend Scope

* Attendance status seed.

* Student attendance submit action.

* Student attendance correction action.

* Teacher attendance submit action.

* Teacher attendance correction action.

* Monthly recap query actions.

* Submission lock tables.

### Frontend Scope

* Student attendance page.

* Teacher attendance page.

* Student attendance recap page.

* Teacher attendance recap page.

* Correction modal/form for authorized users.

### Tasks

* [x] Create attendance migrations and models.
* [x] Seed attendance statuses H/T/I/S/A.
* [x] Implement `SubmitStudentAttendanceAction`.
* [x] Implement `CorrectStudentAttendanceAction`.
* [x] Implement `SubmitTeacherAttendanceAction`.
* [x] Implement `CorrectTeacherAttendanceAction`.
* [x] Implement student attendance page with class/date picker.
* [x] Implement attendance grid defaulting all active students to Hadir.
* [x] Implement teacher attendance page.
* [x] Implement monthly recap query in one date-range query.
* [x] Add feature tests for duplicate submission lock.
* [x] Browser-test student attendance with 30 seeded students.

**M2 verification note:** Attendance schema/seeds migrated successfully in Docker MySQL. Feature tests passed (`37 passed`, `110 assertions`) after clearing cached production config. Frontend build passed. Browser verification passed for admin login, student attendance submit, teacher attendance submit, and 30-student class attendance at `1366x768`.

### M2 Tests

```text
tests/Feature/Attendance/StudentAttendanceSubmitTest.php
tests/Feature/Attendance/StudentAttendanceCorrectionTest.php
tests/Feature/Attendance/TeacherAttendanceSubmitTest.php
tests/Feature/Attendance/TeacherAttendanceCorrectionTest.php
tests/Feature/Attendance/AttendanceAuthorizationTest.php
```

### Acceptance

* Attendance submit creates one row per active student/teacher.

* Duplicate class/date submit blocked.

* Admin/BK can correct student attendance.

* Unauthorized roles cannot correct locked records.

* Monthly recap counts match seed data.

* Page usable at 1366x768.

## 6. M3: Violations

### Goal

Users can record violations, BK validates them, and semester points/thresholds update.

### Backend Scope

* Violation type CRUD.

* Threshold seed and CRUD if needed.

* Student violation CRUD.

* Validation/rejection actions.

* Point total service.

* Evidence upload.

### Frontend Scope

* Violation type management.

* Input violation page.

* Violation list with filters.

* Pending validation page.

* Student profile violation summary.

* Threshold badge display.

### Tasks

* [x] Create violation migrations and models.
* [x] Seed violation types and thresholds.
* [x] Implement violation type CRUD.
* [x] Implement `CreateStudentViolationAction`.
* [x] Implement evidence upload validation and storage.
* [x] Implement `ValidateStudentViolationAction`.
* [x] Implement `RejectStudentViolationAction`.
* [x] Implement point total query by student/semester.
* [x] Implement pending validation UI.
* [x] Implement threshold badge component.
* [x] Add feature tests for pending/validated/rejected point behavior.
* [x] Browser-test full violation flow.

**M3 verification note:** Violation schema/seeds migrated successfully in Docker MySQL. Full Laravel test suite passed (`45 passed`, `137 assertions`) at milestone completion; latest targeted `ViolationTypeCrudTest` passes after detail/edit UX update. Frontend build passed. Browser verification covered admin login, violation type page, student violation creation, pending validation page, validation PATCH request, and validated status persisted in DB. Jenis Pelanggaran list now opens a dedicated detail/edit page on row/card click with Save, Remove, and Back actions.

### M3 Tests

```text
tests/Feature/Violations/ViolationTypeCrudTest.php
tests/Feature/Violations/StudentViolationCreateTest.php
tests/Feature/Violations/StudentViolationValidationTest.php
tests/Feature/Violations/StudentViolationAuthorizationTest.php
tests/Unit/Services/ViolationPointServiceTest.php
```

### Acceptance

* New violation starts pending.

* Pending violation does not add points.

* Validated violation adds points.

* Rejected violation requires reason and does not add points.

* Threshold badge changes at 25, 50, 75, 100+.

* Only Admin/BK can validate/reject.

## 7. M4: Reports, Dashboard, Backup

### Goal

Staff can view dashboard, generate PDFs, and admin can download backup.

### Backend Scope

* Dashboard summary service.

* Student attendance PDF report.

* Teacher attendance PDF report.

* Violation recap PDF report.

* Parent-call letter PDF.

* Database backup action.

* Backup log.

### Frontend Scope

* Dashboard widgets.

* Report filter pages.

* PDF download buttons.

* Backup page.

### Tasks

* [x] Implement `AttendanceSummaryService` for today counts.
* [x] Implement `ViolationSummaryService` or query action for top point students.
* [x] Implement dashboard controller and page.
* [x] Implement report data actions using range queries.
* [x] Build Blade PDF templates with school letterhead.
* [x] Implement DomPDF downloads.
* [x] Implement parent-call letter generator.
* [x] Implement database backup action with safe command execution.
* [x] Implement backup page and log.
* [x] Add authorization tests for report and backup routes.
* [x] Browser-test PDF output and backup download.

**M4 verification note:** Dashboard, reports, PDF downloads, and backup UI/routes implemented. Full Laravel test suite passed (`54 passed`, `186 assertions`) in latest regression after class normalization. Frontend production build passed. Browser verification covered dashboard widgets, reports page, student attendance PDF response, backup page, and real Docker MySQL backup creation. Backup no longer depends on `mysqldump`, avoiding local MariaDB/MySQL client TLS/auth incompatibility in Docker.

### M4 Tests

```text
tests/Feature/Dashboard/DashboardTest.php
tests/Feature/Reports/StudentAttendanceReportTest.php
tests/Feature/Reports/TeacherAttendanceReportTest.php
tests/Feature/Reports/ViolationReportTest.php
tests/Feature/Reports/ParentCallLetterTest.php
tests/Feature/Backup/DatabaseBackupTest.php
```

### Acceptance

* Dashboard loads under 2 seconds with seeded medium dataset.

* PDF files download and include school letterhead.

* Reports enforce permissions.

* Backup downloads with timestamped filename.

* Backup action logged.

## 8. M5: Hardening, UAT, Deployment, Handover

### Goal

App is tested, polished, installed on school PC, and ready for pilot.

### Scope

* Full regression test.

* Browser manual testing.

* Seed/demo cleanup.

* Production `.env` hardening.

* Docker deployment to school PC.

* Windows firewall setup.

* Backup/restore test.

* Handover docs.

### Tasks

* [x] Run all automated tests.
* [x] Run static analysis if configured.
* [x] Build frontend assets production.
* [x] Test all role logins.
* [x] Test all critical user flows manually.
* [x] Prepare deployment package.
* [ ] Install Docker Desktop + WSL2 on school PC.
* [ ] Deploy with Docker Compose.
* [ ] Configure Windows Firewall inbound rule for port 8000 or 80.
* [ ] Set admin password and school settings.
* [ ] Import pilot student data.
* [x] Generate sample reports.
* [x] Download backup and verify restore in dev machine.
* [x] Write handover docs.
* [ ] Train admin/TU on backup SOP.

**M5 verification note:** Local hardening and deployment prep completed. Full Laravel test suite passed (`54 passed`, `186 assertions`) in latest regression after class normalization, production frontend build passed, and Pint style check passed (`165 files`) for the earlier MVP state. Runtime verification covered admin/guru/BK/kepsek logins, dashboard, master-data pages, attendance pages, violation pages, reports, all PDF endpoints, backup creation, and backup list. Restore verification imported fresh backup `backup-20260526-163628.sql` into temporary MySQL database and confirmed `users=4`, `students=10`. Handover docs created in `docs/handover/`. School-PC-only tasks remain unchecked because they require target hardware/LAN and staff participation.

### M5 Tests

Manual checklist:

```text
[x] Admin login/logout
[x] Guru login/logout
[x] BK login/logout
[x] Kepsek login/logout
[x] Student CRUD
[x] Teacher CRUD
[x] Student Excel import valid file
[x] Student Excel import invalid file
[x] Student attendance submit
[x] Student attendance duplicate blocked
[x] Student attendance correction
[x] Teacher attendance submit
[x] Violation create
[x] Violation validate
[x] Violation reject
[x] Dashboard summary
[x] Student attendance PDF
[x] Teacher attendance PDF
[x] Violation recap PDF
[x] Parent-call letter PDF
[x] Backup database download
[ ] App accessed from second device on LAN
```

### Acceptance

* All automated tests pass.

* All manual checklist items pass.

* App accessible from at least one other device over LAN.

* Admin can perform backup without terminal.

* Handover docs completed.

## 9. M6: Wali Murid Access And Child Reports

### Goal

Wali murid can securely view only their own child's attendance, violation, point, and report summary.

### Backend Scope

* Add `wali-murid` role and guardian account linking.
* Add parent-child authorization boundary.
* Add child attendance summary endpoint.
* Add child violation and point summary endpoint.
* Add parent-access activity logs.

### Frontend Scope

* Wali murid dashboard.
* Child report detail page.
* Mobile-first parent layout.

### Tasks

* [x] Design guardian account data model.
* [x] Implement guardian-child relationship and policies.
* [x] Implement Wali Murid login redirect/dashboard.
* [x] Implement child-only attendance and violation report views.
* [x] Add tests proving guardian cannot access other students.
* [ ] Browser-test on Android/iPhone width.

**M6 implementation note:** Guardian pivot, `wali-murid` role/permissions, child-only guardian routes, guardian Vue pages, and admin user linking UI are implemented. Verification passed: `docker compose exec -T app php artisan test --filter=Guardian` (6 tests), `docker compose exec -T app php artisan test --filter=RolePermissionTest` (3 tests), full suite `docker compose exec -T app php artisan test` (60 tests / 196 assertions), and `docker compose exec -T app npm run build`. Mobile-width browser check remains pending before marking M6 fully complete.

### Acceptance

* Wali murid sees only linked child data.
* Unauthorized child access returns 403.
* Parent dashboard works well on mobile browser.

## 10. M7: WhatsApp Sharing

### Goal

Staff can send attendance and violation information to wali murid through a controlled WhatsApp flow.

### Backend Scope

* WhatsApp provider/API decision or safe `wa.me` manual handoff.
* Message template storage.
* Message rendering for attendance and violations.
* Single-student send.
* Broadcast per class.
* Sent-message history.

### Frontend Scope

* `Kirim WhatsApp` menu.
* Message preview before send.
* Single-send button from attendance/violation detail.
* Broadcast page per class.
* Sent history table.

### Tasks

* [x] Choose WhatsApp integration approach: local `wa.me` manual handoff for M7.
* [x] Implement message templates for attendance and violations.
* [x] Implement send/preview workflow.
* [x] Implement broadcast per class with confirmation.
* [x] Implement sent history and activity logs.
* [ ] Add provider failure handling tests after official WhatsApp API/provider is selected.

**M7 implementation note:** M7 uses manual `wa.me` handoff, not automatic provider/API sending. Staff preview a message, system records the prepared attempt in `whatsapp_messages` and activity logs, then opens WhatsApp Web/app. Provider delivery confirmation remains future work. Verification passed: migration ran, `RolePermissionSeeder` reran, `docker compose exec -T app php artisan test --filter=WhatsApp` (6 tests / 17 assertions), `docker compose exec -T app php artisan test --filter=RolePermissionTest` (4 tests / 7 assertions), full suite `docker compose exec -T app php artisan test` (66 tests / 213 assertions), and `docker compose exec -T app npm run build`.

### Acceptance

* Staff can preview message before sending.
* Guardian phone is taken from student data.
* Every send attempt is logged.
* Broadcast requires confirmation.

## 11. M8: QR Attendance And Time Tracking

### Goal

Attendance can optionally record secure QR scans, arrival time, departure time, and lateness notes.

### Backend Scope

* Student QR token model.
* Hashed student token validation.
* Arrival and departure timestamps.
* Lateness rule based on school settings.
* Scan activity logs.

### Frontend Scope

* QR scanner page.
* Attendance time display.
* Late note workflow.
* Admin setting for attendance time rules.

### Tasks

* [x] Design student QR token security.
* [x] Add attendance time columns/migrations.
* [x] Implement scan endpoint and validation.
* [x] Implement scanner UI.
* [x] Add tests for invalid/reused tokens.
* [ ] Browser-test camera permissions on phone.

**M8 implementation note:** M8 uses secure hashed student QR tokens generated from Data Siswa. QR scanner is sessionless: staff selects date and scan type, scans student QR, and the backend derives student/class from the QR before recording arrival/departure timestamps and source `qr`; late arrivals after school setting threshold become status `T` with automatic note. Scanner supports native `BarcodeDetector` when available, `jsQR` fallback, and manual token fallback. Phone camera browser testing remains pending.

### Acceptance

* Static copied QR cannot be reused indefinitely.
* Scan records correct student/time.
* Manual attendance still works when camera is unavailable.

## 12. M9: Poin Karakter / Positive Behavior

### Goal

School can track positive behavior points so the system supports education and appreciation, not only punishment.

### Backend Scope

* Positive point type CRUD.
* Positive point transaction input.
* Student positive point totals by semester.
* Combined character/discipline report data.

### Frontend Scope

* `Poin Karakter` menu.
* Positive point type management.
* Positive point input page.
* Student character summary.

### Tasks

* [x] Create positive point schema and models.
* [x] Implement point type CRUD.
* [x] Implement positive point input action.
* [x] Implement positive point totals.
* [ ] Add printable combined character/discipline report.
* [x] Add tests for role access and totals.

**M9 implementation note:** M9 adds `character_point_types` and `student_character_points`, role permissions, Poin Karakter list/input pages, Jenis Poin Karakter CRUD, semester positive totals, and activity logs. Positive points are tracked separately and do not reduce violation points. Verification passed: migration ran, `RolePermissionSeeder` reran, `docker compose exec -T app php artisan test --filter=CharacterPoint` (6 tests / 19 assertions), `docker compose exec -T app php artisan test --filter=RolePermissionTest` (6 tests / 14 assertions), full suite `docker compose exec -T app php artisan test` (82 tests / 260 assertions), and `docker compose exec -T app npm run build`.

### Acceptance

* Guru/BK can add positive points.
* Student summary shows positive and violation points separately.
* Character report can be printed.

## 13. M10: Notifications, Charts, Exports, Dark Mode

### Goal

Add client-requested monitoring polish after core workflows are stable.

### Backend Scope

* Notification triggers for Alpha, heavy violation, threshold crossing, and monthly recap ready.
* Optional email notification channel.
* Chart aggregation queries.
* Excel report export actions.

### Frontend Scope

* Notification center.
* Dashboard charts for attendance and violations.
* Excel export buttons.
* Optional dark mode toggle.

### Tasks

* [x] Implement notification models and triggers.
* [x] Implement dashboard chart data endpoints.
* [x] Add Excel exports for reports.
* [x] Add notification UI.
* [x] Add dark mode if stakeholder confirms.
* [x] Performance-test chart queries through feature tests and build.

**M10 implementation note:** M10 adds `school_notifications`, role-scoped notification center, Alpha/heavy violation/threshold notification triggers, lightweight dashboard charts, Excel report downloads, and localStorage dark-mode toggle. Email and official WhatsApp provider delivery remain future. Verification passed: `docker compose exec -T app php artisan test` (89 tests / 280 assertions) and `docker compose exec -T app npm run build`.

### Acceptance

* Threshold and Alpha notifications are created automatically.
* Charts load fast with seeded medium dataset.
* Excel reports match PDF filters.
* Dark mode remains readable if enabled.

## 14. Risk Register

| Risk                                   | Impact              | Mitigation                                                                   |
| -------------------------------------- | ------------------- | ---------------------------------------------------------------------------- |
| Laravel 13 package compatibility issue | Delay bootstrap     | Use latest stable Laravel version available and record exact version in docs |
| School PC underpowered                 | Slow reports        | Keep queries range-based and avoid heavy charts                              |
| Staff unfamiliar with Docker           | Support burden      | Developer handles setup; staff only use browser                              |
| Excel format inconsistent              | Import failures     | Provide locked template and row-level error messages                         |
| Internet unavailable                   | Online access fails | MVP LAN works without internet                                               |
| PC server turned off                   | App unavailable     | Handover SOP and physical label on server PC                                 |
| Backup forgotten                       | Data loss           | Add visible backup page and admin SOP                                        |

## 15. Definition Of Done

Feature is done only when:

* Migration/model exists if data feature.

* Form Request validation exists for write operations.

* Permission enforced at route/controller/policy level.

* Feature test covers happy path and unauthorized access.

* UI page tested in browser.

* Activity log added for important write/export/backup actions.

* No v2 scope included.
