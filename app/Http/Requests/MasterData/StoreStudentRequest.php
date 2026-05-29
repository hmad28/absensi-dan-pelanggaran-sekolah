<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('students.create');
    }

    public function rules(): array
    {
        return [
            'nis' => ['required', 'string', 'max:20', Rule::unique('students', 'nis')],
            'nisn' => ['nullable', 'string', 'max:20', Rule::unique('students', 'nisn')],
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
