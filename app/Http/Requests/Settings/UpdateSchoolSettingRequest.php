<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSchoolSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('settings.manage');
    }

    public function rules(): array
    {
        return [
            'school_name' => ['required', 'string', 'max:150'],
            'npsn' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:2000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'website' => ['nullable', 'string', 'max:150'],
            'principal_name' => ['nullable', 'string', 'max:100'],
            'principal_nip' => ['nullable', 'string', 'max:50'],
            'letterhead_footer' => ['nullable', 'string', 'max:2000'],
            'student_attendance_start_time' => ['nullable', 'date_format:H:i'],
            'student_attendance_late_after' => ['nullable', 'date_format:H:i'],
            'student_attendance_departure_time' => ['nullable', 'date_format:H:i'],
        ];
    }
}
