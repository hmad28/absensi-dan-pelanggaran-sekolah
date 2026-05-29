<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolClass extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $table = 'classes';

    protected $fillable = [
        'academic_level_id',
        'name',
        'homeroom_teacher_id',
        'status',
        'sort_order',
    ];

    protected $appends = ['display_name'];

    public function academicLevel(): BelongsTo
    {
        return $this->belongsTo(AcademicLevel::class);
    }

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(function (): string {
            $level = $this->academicLevel;
            $section = trim((string) $this->name);

            if (! $level) {
                return $section;
            }

            if (preg_match('/^[A-Za-z]$/', $section) === 1) {
                return "Kelas {$level->numeric_value}{$section}";
            }

            return trim("Kelas {$level->numeric_value} {$section}");
        });
    }
}
