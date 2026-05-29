<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentViolation;
use InvalidArgumentException;

class WhatsAppMessageService
{
    /** @return array{recipient_name: ?string, recipient_phone: string, message: string, handoff_url: string} */
    public function attendancePreview(StudentAttendance $attendance): array
    {
        $attendance->loadMissing(['student.schoolClass.academicLevel', 'status']);
        $student = $attendance->student;
        $phone = $this->normalizePhone($student);
        $className = $student->schoolClass?->display_name ?? '-';
        $date = $attendance->date?->translatedFormat('d F Y') ?? '-';
        $status = $attendance->status?->name ?? '-';
        $note = filled($attendance->note) ? "\nCatatan: {$attendance->note}" : '';

        $message = "Assalamu'alaikum Bapak/Ibu {$student->guardian_name}.\n\nInformasi absensi ananda {$student->full_name} ({$className}) pada {$date}: {$status}.{$note}\n\nTerima kasih.\nCahaya Sunnah School System";

        return $this->payload($student, $phone, $message);
    }

    /** @return array{recipient_name: ?string, recipient_phone: string, message: string, handoff_url: string} */
    public function violationPreview(StudentViolation $violation): array
    {
        $violation->loadMissing(['student.schoolClass.academicLevel', 'violationType']);
        $student = $violation->student;
        $phone = $this->normalizePhone($student);
        $className = $student->schoolClass?->display_name ?? '-';
        $date = $violation->date?->translatedFormat('d F Y') ?? '-';
        $type = $violation->violationType?->name ?? 'Pelanggaran';
        $note = filled($violation->note) ? "\nCatatan: {$violation->note}" : '';

        $message = "Assalamu'alaikum Bapak/Ibu {$student->guardian_name}.\n\nKami informasikan bahwa ananda {$student->full_name} ({$className}) tercatat melakukan {$type} pada {$date}.\nKategori: {$violation->category_snapshot}\nPoin: {$violation->points_snapshot}\nStatus: {$violation->status}{$note}\n\nTerima kasih.\nCahaya Sunnah School System";

        return $this->payload($student, $phone, $message);
    }

    private function normalizePhone(Student $student): string
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $student->guardian_phone);

        if (blank($phone)) {
            throw new InvalidArgumentException('Nomor WhatsApp wali murid belum diisi.');
        }

        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        if (! str_starts_with($phone, '62')) {
            throw new InvalidArgumentException('Nomor WhatsApp wali murid harus memakai format Indonesia, contoh 08123456789 atau 628123456789.');
        }

        if (strlen($phone) < 10) {
            throw new InvalidArgumentException('Nomor WhatsApp wali murid terlalu pendek.');
        }

        return $phone;
    }

    /** @return array{recipient_name: ?string, recipient_phone: string, message: string, handoff_url: string} */
    private function payload(Student $student, string $phone, string $message): array
    {
        return [
            'recipient_name' => $student->guardian_name,
            'recipient_phone' => $phone,
            'message' => $message,
            'handoff_url' => 'https://wa.me/'.$phone.'?text='.rawurlencode($message),
        ];
    }
}
