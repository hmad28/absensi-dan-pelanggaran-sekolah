<?php

namespace App\Http\Requests\MasterData;

use App\Models\Student;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('students.update');
    }

    public function rules(): array
    {
        $student = $this->route('student');

        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')->ignore($student instanceof Student ? $student->id : null)],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')->ignore($student instanceof Student ? $student->id : null)],
            'full_name' => ['required', 'string', 'max:100'],
            'class_id' => ['required', 'uuid', Rule::exists('classes', 'id')->where('status', 'active')],
            'gender' => ['required', Rule::in(['male', 'female'])],
            'guardian_name' => ['nullable', 'string', 'max:100'],
            'guardian_phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
        ];
    }
}
