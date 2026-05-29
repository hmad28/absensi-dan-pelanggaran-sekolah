<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppMessage extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'whatsapp_messages';

    protected $fillable = [
        'user_id',
        'student_id',
        'student_attendance_id',
        'student_violation_id',
        'message_type',
        'recipient_name',
        'recipient_phone',
        'message',
        'handoff_url',
        'status',
    ];

    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function studentAttendance(): BelongsTo
    {
        return $this->belongsTo(StudentAttendance::class);
    }

    public function studentViolation(): BelongsTo
    {
        return $this->belongsTo(StudentViolation::class);
    }
}
