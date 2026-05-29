<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolSetting extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'school_name',
        'npsn',
        'address',
        'phone',
        'email',
        'website',
        'principal_name',
        'principal_nip',
        'logo_path',
        'letterhead_footer',
        'active_semester_id',
        'student_attendance_start_time',
        'student_attendance_late_after',
        'student_attendance_departure_time',
    ];

    public function activeSemester(): BelongsTo
    {
        return $this->belongsTo(Semester::class, 'active_semester_id');
    }
}
