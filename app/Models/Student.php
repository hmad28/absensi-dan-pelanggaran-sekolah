<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $appends = ['has_qr_token'];

    protected $hidden = ['qr_token', 'qr_token_hash'];

    protected $fillable = [
        'nis',
        'nisn',
        'full_name',
        'class_id',
        'gender',
        'guardian_name',
        'guardian_phone',
        'address',
        'photo_path',
        'qr_token_hash',
        'qr_token',
        'status',
    ];

    protected function qrToken(): Attribute
    {
        return Attribute::make(
            get: fn (?string $value) => $value ? decrypt($value) : null,
            set: fn (?string $value) => $value ? encrypt($value) : null,
        );
    }

    protected function hasQrToken(): Attribute
    {
        return Attribute::get(fn (): bool => filled($this->qr_token_hash));
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function guardianUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'guardian_student')
            ->withPivot('relationship')
            ->withTimestamps();
    }
}
