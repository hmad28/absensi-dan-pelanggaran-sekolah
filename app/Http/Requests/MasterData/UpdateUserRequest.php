<?php

namespace App\Http\Requests\MasterData;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('users.manage');
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user instanceof User ? $user->id : null)],
            'password' => ['nullable', 'string', 'min:8'],
            'teacher_id' => ['nullable', 'uuid', Rule::exists('teachers', 'id')],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'role' => ['required', Rule::in(['admin-sekolah', 'guru-kelas', 'bk-walas', 'kepala-sekolah', 'wali-murid'])],
            'guardian_student_ids' => ['array'],
            'guardian_student_ids.*' => ['uuid', Rule::exists('students', 'id')],
        ];
    }
}
