<?php

namespace App\Services;

use App\Models\SchoolClass;
use App\Models\SchoolNotification;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use App\Models\User;

class SchoolNotificationService
{
    /** @return array<int, SchoolNotification> */
    public function notifyAbsentStudent(StudentAttendance $attendance): array
    {
        $attendance->loadMissing(['student.guardianUsers', 'schoolClass.academicLevel', 'status']);

        if ($attendance->status?->code !== 'A') {
            return [];
        }

        $student = $attendance->student;
        $className = $attendance->schoolClass?->display_name ?? '-';
        $created = [];

        foreach (['admin-sekolah', 'bk-walas'] as $role) {
            $created[] = $this->createOnce([
                'type' => 'attendance_absent',
                'student_id' => $student->id,
                'class_id' => $attendance->class_id,
                'target_role' => $role,
                'target_user_id' => null,
                'title' => 'Siswa alpha',
                'message' => "{$student->full_name} ({$className}) tercatat Alpha pada {$attendance->date->toDateString()}.",
            ]);
        }

        foreach ($student->guardianUsers as $guardian) {
            $created[] = $this->createOnce([
                'type' => 'attendance_absent',
                'student_id' => $student->id,
                'class_id' => $attendance->class_id,
                'target_role' => null,
                'target_user_id' => $guardian->id,
                'title' => 'Absensi anak: Alpha',
                'message' => "{$student->full_name} tercatat Alpha pada {$attendance->date->toDateString()}.",
            ]);
        }

        return array_values(array_filter($created));
    }

    /** @return array<int, SchoolNotification> */
    public function notifyValidatedViolation(StudentViolation $violation, ViolationPointService $points): array
    {
        $violation->loadMissing(['student.guardianUsers', 'schoolClass.academicLevel', 'violationType']);

        if ($violation->status !== 'validated') {
            return [];
        }

        $student = $violation->student;
        $created = [];

        if ($violation->category_snapshot === 'berat') {
            $created = array_merge($created, $this->notifyHeavyViolation($violation));
        }

        $total = $points->totalFor($student, $violation->semester_id);
        $threshold = $points->thresholdForPoints($total);

        if ($threshold && $total >= $threshold->points && $total - $violation->points_snapshot < $threshold->points) {
            $created = array_merge($created, $this->notifyThresholdCrossed($student, $total));
        }

        return $created;
    }

    /** @return array<int, SchoolNotification> */
    public function notifyHeavyViolation(StudentViolation $violation): array
    {
        $student = $violation->student;
        $className = $violation->schoolClass?->display_name ?? '-';
        $created = [];

        foreach (['admin-sekolah', 'bk-walas', 'kepala-sekolah'] as $role) {
            $created[] = $this->createOnce([
                'type' => 'heavy_violation',
                'student_id' => $student->id,
                'class_id' => $violation->class_id,
                'target_role' => $role,
                'target_user_id' => null,
                'title' => 'Pelanggaran berat tervalidasi',
                'message' => "{$student->full_name} ({$className}) memiliki pelanggaran berat tervalidasi.",
            ]);
        }

        foreach ($student->guardianUsers as $guardian) {
            $created[] = $this->createOnce([
                'type' => 'heavy_violation',
                'student_id' => $student->id,
                'class_id' => $violation->class_id,
                'target_role' => null,
                'target_user_id' => $guardian->id,
                'title' => 'Pelanggaran berat anak',
                'message' => "{$student->full_name} memiliki pelanggaran berat yang sudah divalidasi sekolah.",
            ]);
        }

        return array_values(array_filter($created));
    }

    /** @return array<int, SchoolNotification> */
    public function notifyThresholdCrossed(Student $student, int $totalPoints): array
    {
        $student->loadMissing(['schoolClass.academicLevel', 'guardianUsers']);
        $className = $student->schoolClass?->display_name ?? '-';
        $created = [];

        foreach (['admin-sekolah', 'bk-walas', 'kepala-sekolah'] as $role) {
            $created[] = $this->createOnce([
                'type' => 'violation_threshold',
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'target_role' => $role,
                'target_user_id' => null,
                'title' => 'Batas poin pelanggaran tercapai',
                'message' => "{$student->full_name} ({$className}) mencapai {$totalPoints} poin pelanggaran.",
            ]);
        }

        foreach ($student->guardianUsers as $guardian) {
            $created[] = $this->createOnce([
                'type' => 'violation_threshold',
                'student_id' => $student->id,
                'class_id' => $student->class_id,
                'target_role' => null,
                'target_user_id' => $guardian->id,
                'title' => 'Batas poin pelanggaran anak',
                'message' => "{$student->full_name} mencapai {$totalPoints} poin pelanggaran.",
            ]);
        }

        return array_values(array_filter($created));
    }

    public function notifyMonthlyRecapReady(string $month, ?SchoolClass $schoolClass = null): void
    {
        $className = $schoolClass?->display_name;

        foreach (['admin-sekolah', 'bk-walas', 'kepala-sekolah'] as $role) {
            $this->createOnce([
                'type' => 'monthly_recap',
                'student_id' => null,
                'class_id' => $schoolClass?->id,
                'target_role' => $role,
                'target_user_id' => null,
                'title' => 'Rekap bulanan siap dicek',
                'message' => $className ? "Rekap bulan {$month} untuk {$className} siap dicek." : "Rekap bulan {$month} siap dicek.",
            ]);
        }
    }

    public function visibleFor(User $user)
    {
        $roles = $user->getRoleNames()->all();
        $studentIds = $user->guardianStudents()->pluck('students.id')->all();

        return SchoolNotification::query()
            ->with(['student:id,full_name,nis,class_id', 'student.schoolClass.academicLevel:id,name,numeric_value'])
            ->where(function ($query) use ($user, $roles, $studentIds): void {
                $query->where('target_user_id', $user->id)
                    ->orWhereIn('target_role', $roles);

                if ($studentIds) {
                    $query->orWhere(function ($childQuery) use ($studentIds): void {
                        $childQuery->whereIn('student_id', $studentIds)->whereNull('target_role');
                    });
                }
            });
    }

    public function unreadCountFor(User $user): int
    {
        return (int) $this->visibleFor($user)->whereNull('read_at')->count();
    }

    private function createOnce(array $data): ?SchoolNotification
    {
        $exists = SchoolNotification::query()
            ->where('type', $data['type'])
            ->where('student_id', $data['student_id'])
            ->where('class_id', $data['class_id'])
            ->where('target_role', $data['target_role'])
            ->where('target_user_id', $data['target_user_id'])
            ->where('title', $data['title'])
            ->where('message', $data['message'])
            ->exists();

        if ($exists) {
            return null;
        }

        return SchoolNotification::create($data);
    }
}
