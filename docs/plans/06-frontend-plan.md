# Frontend Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build clear, fast, staff-friendly Inertia Vue frontend for Cahaya Sunnah MVP optimized for 1366x768 school PC screens.

**Architecture:** Use Inertia pages for route-level screens, shared authenticated/guest layouts, Tailwind utility components, and typed props where useful. Keep forms simple, table-heavy workflows efficient, and permissions reflected in navigation/actions.

**Tech Stack:** Vue 3, TypeScript, Inertia.js, Tailwind CSS, Vite.

---

## 1. UX Principles

1. Staff-first, not SaaS-showcase UI.
2. Primary actions visible without hunting.
3. Forms use Indonesian labels and validation messages.
4. Tables fit 1366x768 with compact spacing.
5. Attendance input must be fast: keyboard/mouse friendly.
6. Dangerous actions require confirmation.
7. Disable/hide actions user cannot perform.
8. Print/download flows must be obvious.

## 2. Layout

### 2.1 Authenticated App Layout

File:

```text
resources/js/Layouts/AuthenticatedLayout.vue
```

Structure:

```text
+--------------------------------------------------+
| Topbar: app name, current user, logout           |
+-------------+------------------------------------+
| Sidebar     | Page content                       |
| navigation  |                                    |
|             |                                    |
+-------------+------------------------------------+
```

Current MVP sidebar groups:

```text
Beranda
Data Siswa
Data Guru
Kelas
Absensi Siswa
Absensi Guru
Pelanggaran
Jenis Pelanggaran
Laporan & Cetak
Pengaturan
Backup
User
Kalender Akademik
```

Client brief target menu also includes `Kirim WhatsApp`, QR attendance, `Poin Karakter`, and Kalender Akademik; WhatsApp was added in M7, QR attendance in M8, Poin Karakter in M9, and holiday calendar after attendance cutoff refinement.

Responsive rule:

- Desktop primary target 1366x768.
- Sidebar collapses to drawer below 1024px.
- Mobile polish is secondary but app must remain usable.

### 2.2 Guest Layout

File:

```text
resources/js/Layouts/GuestLayout.vue
```

Used by:

```text
resources/js/Pages/Auth/Login.vue
```

## 3. Shared Components

Create components:

```text
resources/js/Components/App/PageHeader.vue
resources/js/Components/App/Sidebar.vue
resources/js/Components/App/Topbar.vue
resources/js/Components/App/PermissionGate.vue
resources/js/Components/App/FlashMessage.vue
resources/js/Components/Forms/FormError.vue
resources/js/Components/Forms/FieldLabel.vue
resources/js/Components/Forms/ConfirmDialog.vue
resources/js/Components/Tables/DataTable.vue
resources/js/Components/Tables/Pagination.vue
resources/js/Components/Attendance/AttendanceStatusSelect.vue
resources/js/Components/Attendance/StudentAttendanceGrid.vue
resources/js/Components/Attendance/TeacherAttendanceGrid.vue
resources/js/Components/Violations/ViolationStatusBadge.vue
resources/js/Components/Violations/ViolationThresholdBadge.vue
resources/js/Components/Reports/ReportFilterBar.vue
```

## 4. TypeScript Types

Create:

```text
resources/js/types/auth.ts
resources/js/types/school.ts
resources/js/types/students.ts
resources/js/types/teachers.ts
resources/js/types/attendance.ts
resources/js/types/violations.ts
resources/js/types/reports.ts
resources/js/types/pagination.ts
```

Core types:

```ts
export type User = {
  id: string
  name: string
  email: string
  roles: string[]
  permissions: string[]
}
```

```ts
export type AcademicLevel = {
  id: string
  name: string
  numeric_value: number
}

export type SchoolClass = {
  id: string
  academic_level_id: string
  academic_level?: AcademicLevel
  name: string
  display_name: string
  homeroom_teacher_id: string | null
  homeroom_teacher_name: string | null
  status: 'active' | 'inactive'
}
```

```ts
export type AttendanceStatus = {
  id: string
  code: 'H' | 'T' | 'I' | 'S' | 'A'
  name: string
  slug: 'present' | 'late' | 'permit' | 'sick' | 'absent'
  requires_note: boolean
}
```

## 5. Pages

## 5.1 Auth Login

File:

```text
resources/js/Pages/Auth/Login.vue
```

Fields:

- Email.
- Password.
- Remember me optional.
- Submit button.

Behavior:

- Shows validation errors.
- Redirects to dashboard after login.

## 5.2 Dashboard

File:

```text
resources/js/Pages/Dashboard/Index.vue
```

Widgets:

1. Kehadiran siswa hari ini.
2. Absensi guru hari ini.
3. Pelanggaran hari ini.
4. Top 5 siswa poin tertinggi.

No chart in MVP. Use cards + small table.

## 5.3 Students

Files:

```text
resources/js/Pages/Students/Index.vue
resources/js/Pages/Students/Create.vue
resources/js/Pages/Students/Edit.vue
resources/js/Pages/Students/Import.vue
resources/js/Pages/Students/Show.vue
```

Index features:

- Live search by NIS/NISN/name.
- Filter class.
- Filter status.
- Paginated table/card list.
- Create button if permission.
- Import button if permission.
- Row/card click opens detail/edit page; detail page contains edit and remove actions.

Create/Edit fields:

- NIS.
- NISN optional.
- Nama lengkap.
- Kelas.
- Jenis kelamin.
- Nama wali.
- No HP wali.
- Alamat.
- Foto optional.
- Status.

Import page:

- Download template button.
- File input.
- Upload button.
- Error table with row/field/message.
- Success summary.

## 5.4 Teachers

Files:

```text
resources/js/Pages/Teachers/Index.vue
resources/js/Pages/Teachers/Create.vue
resources/js/Pages/Teachers/Edit.vue
```

Fields:

- NIP optional.
- Nama lengkap.
- Jabatan.
- No HP.
- Can input teacher attendance checkbox.
- Status.

## 5.5 Classes

Files:

```text
resources/js/Pages/Classes/Index.vue
resources/js/Pages/Classes/Create.vue
resources/js/Pages/Classes/Edit.vue
```

Fields:

- Tingkat (`academic_level_id`).
- Nama ruang/kelompok (`name`), e.g. `A`, `B`, `Abu Bakar`.
- Display label from backend accessor (`display_name`), e.g. `Kelas 7A`.
- Wali kelas optional.
- Sort order.
- Status.

Index behavior:

- Row/card click opens `Detail Kelas` page.
- Detail page shows summary and editable form with Save, Remove, and Back actions.

## 5.6 Student Attendance

Files:

```text
resources/js/Pages/Attendance/Students/Index.vue
resources/js/Pages/Attendance/Students/Recap.vue
resources/js/Pages/Attendance/Students/QrScanner.vue
resources/js/Pages/Attendance/Students/QrToken.vue
resources/js/Components/Attendance/StudentAttendanceGrid.vue
```

Index workflow:

1. User selects date.
2. User optionally selects class.
3. User can filter by attendance status and scan state: Sudah scan, Belum scan, or Semua.
4. Default scan state is Sudah scan, preserving the daily scanned-ledger view.
5. Belum scan shows active students without an attendance row for the selected date, so teachers can find missing/unscanned students.
6. User opens QR Scanner, selects date/scan type, grants camera permission, then scans student QR.
7. Successful scan creates or updates one student attendance row with arrival/departure time and status.
8. User clicks Kunci / Finalisasi Absensi after scanning is complete.
9. Finalization locks existing rows only and does not mark missing students as Hadir by default.

Roster columns:

```text
Nama Siswa | NIS | Datang | Pulang | Status | Catatan
```

QR ownership:

- Student QR generation/printing is exposed from Data Siswa detail page.
- QR scanner remains under Absensi Siswa for staff daily scan workflow.

Correction mode:

- Visible only after attendance is locked/submitted and for authorized roles.
- Correction saves one existing row at a time.

## 5.7 Teacher Attendance

Files:

```text
resources/js/Pages/Attendance/Teachers/Index.vue
resources/js/Pages/Attendance/Teachers/Recap.vue
resources/js/Components/Attendance/TeacherAttendanceGrid.vue
```

Grid columns:

```text
No | NIP | Nama Guru | Jabatan | Status | Catatan
```

## 5.8 Violations

Files:

```text
resources/js/Pages/Violations/Index.vue
resources/js/Pages/Violations/Create.vue
resources/js/Pages/Violations/Edit.vue
resources/js/Pages/Violations/Pending.vue
resources/js/Pages/Violations/Types/Index.vue
resources/js/Pages/Violations/Types/Create.vue
resources/js/Pages/Violations/Types/Edit.vue
```

Violation input fields:

- Date.
- Student search/select.
- Violation type.
- Auto-displayed category and points.
- Note.
- Evidence optional.

Violation type management:

- List row/card click opens `Detail Jenis Pelanggaran` page.
- Detail page shows category, points, status summary, editable form, Save, Remove, and Back actions.
- Category badges use distinct colors: ringan yellow, sedang orange, berat red.

Pending validation page:

- Table pending violations.
- Validate button.
- Reject button opens reason dialog.

Status badge colors:

```text
pending: yellow
validated: green
rejected: red
```

Threshold badge colors:

```text
<25: gray
25-49: yellow
50-74: orange
75-99: red
100+: dark red
```

## 5.9 Reports

Files:

```text
resources/js/Pages/Reports/StudentAttendance.vue
resources/js/Pages/Reports/TeacherAttendance.vue
resources/js/Pages/Reports/ViolationRecap.vue
resources/js/Pages/Reports/ParentCallLetter.vue
```

Student attendance filters:

- Class.
- Month.
- Button: Preview optional.
- Button: Download PDF.

Teacher attendance filters:

- Month.
- Button: Download PDF.

Violation filters:

- Semester.
- Class optional.
- Student optional.
- Status default validated.
- Button: Download PDF.

Parent-call letter filters:

- Student.
- Semester.
- Threshold/action.
- Button: Download PDF.

## 5.10 Settings

Files:

```text
resources/js/Pages/Settings/School.vue
resources/js/Pages/Settings/Users/Index.vue
resources/js/Pages/Settings/Users/Create.vue
resources/js/Pages/Settings/Users/Edit.vue
```

School settings fields:

- School name.
- NPSN.
- Address.
- Phone.
- Email.
- Website.
- Principal name.
- Principal NIP.
- Logo upload.
- Letterhead footer.
- Active semester.

User fields:

- Name.
- Email.
- Password create/reset.
- Role.
- Linked teacher optional.
- Status.

## 5.11 Backup

File:

```text
resources/js/Pages/Backup/Index.vue
```

UI:

- Warning card: save backup outside server PC.
- Button: Download Database Backup.
- Backup history table.

Do not expose restore UI in MVP unless stakeholder explicitly requires it; restore should be developer SOP to reduce accidental data loss.

## 6. Navigation Permissions

Create:

```text
resources/js/lib/permissions.ts
```

Functions:

```ts
export function can(user: User, permission: string): boolean {
  return user.permissions.includes(permission)
}

export function hasRole(user: User, role: string): boolean {
  return user.roles.includes(role)
}
```

Sidebar visibility:

| Menu | Permission |
|---|---|
| Data Siswa | students.view |
| Data Guru | teachers.view |
| Absensi Siswa | attendance.students.input |
| Absensi Guru | attendance.teachers.input |
| Pelanggaran | violations.input or violations.validate |
| Laporan | reports.view-all or reports.print |
| Pengaturan | settings.manage or users.manage |
| Backup | backup.download |

Backend still enforces real authorization. Frontend permission only improves UX.

Client brief future menu items:

| Menu | MVP status | Future permission idea |
|---|---|---|
| Poin Karakter | Implemented M9 | character-points.view / character-points.input / character-points.manage-types |
| Kirim WhatsApp | Roadmap | whatsapp.send / whatsapp.broadcast |
| Wali Murid dashboard | Roadmap | guardians.view-own-child |

Do not show roadmap menus in the current MVP sidebar until backend routes and policies exist.

## 7. Form Patterns

Use Inertia `useForm`.

Example:

```ts
const form = useForm({
  nis: '',
  nisn: '',
  full_name: '',
  class_id: '',
  gender: 'male',
  guardian_name: '',
  guardian_phone: '',
  address: '',
  status: 'active',
  photo: null as File | null,
})

function submit() {
  form.post(route('students.store'), {
    forceFormData: true,
  })
}
```

Error display:

```vue
<FormError :message="form.errors.nis" />
```

## 8. Table Patterns

DataTable props:

```ts
type Column<T> = {
  key: keyof T | string
  label: string
  class?: string
}
```

Keep MVP table simple. No advanced column resizing or drag/drop.

## 9. Accessibility

Minimum requirements:

- Labels connected to inputs.
- Buttons have text, not icon-only unless aria-label present.
- Error text appears near field.
- Keyboard can submit forms.
- Dialogs keep focus inside modal while open when modal UI is used.
- Color badges also include text.

## 10. Browser Verification Checklist

Run dev server and verify:

```bash
npm run dev
```

Pages to open manually:

```text
/login
/dashboard
/students
/students/create
/students-import
/teachers
/classes
/attendance/students
/attendance/teachers
/violations
/violations/pending
/reports/student-attendance
/settings/school
/backup
```

Check each at 1366x768:

- Sidebar visible.
- Primary button visible.
- Table not unusably clipped.
- Form errors readable.
- No console errors.

## 11. Post-MVP Frontend Screens From Client Brief

Do not add these screens to current MVP navigation until backend support exists:

- Wali Murid dashboard for child-only reports — implemented in M6.
- Kirim WhatsApp page with message preview, single send, broadcast per class, and sent history — implemented in M7 with manual `wa.me` handoff.
- QR scanner page for attendance — implemented in M8 with camera support where `BarcodeDetector` exists and manual token fallback.
- Poin Karakter page for positive behavior input, type management, and semester totals — implemented in M9.
- Notification center — implemented in M10 as role-scoped in-app notifications with unread badge.
- Lightweight dashboard widgets for attendance, violation, and character-point trends — implemented in M10 without a chart dependency.
- Excel export buttons on report screens — implemented in M10 for attendance, violations, and character points.
- Dark mode toggle — implemented in M10 as local browser preference via `localStorage`.

## 12. Frontend Implementation Checklist

- [x] Configure Tailwind/Vite frontend stack.
- [x] Build AuthenticatedLayout sidebar/header shell.
- [x] Add TypeScript helpers and typed props where useful.
- [x] Build shared form/table/pagination components.
- [x] Build auth/login page.
- [x] Build dashboard page.
- [x] Build master data pages.
- [x] Build attendance pages.
- [x] Build violation pages.
- [x] Build report filter pages.
- [x] Build settings/user pages.
- [x] Build backup page.
- [x] Browser/runtime-test MVP flows.
- [x] Add modern desktop and mobile app-like responsive layout.
- [x] Add school color palette and local SVG icons across navigation, dashboard cards, and action buttons.
- [x] Add live search/filter behavior through debounced Inertia requests.
- [x] Convert master data and violation type list UX to row/card click opening detail/edit pages with edit/remove actions.
- [x] Update class UI to normalized `academic_levels` + `display_name` labels.

**Implementation note:** Frontend is complete through M10 local verification. The app uses Tailwind utility styling, local Vue components, local SVG icons, debounced Inertia search, role-scoped notification UI, lightweight CSS charts, Excel report buttons, and a localStorage dark-mode toggle; it does not use Livewire, shadcn-vue, or chart libraries.

