<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('students.view');
    }

    public function view(User $user, Student $student): bool
    {
        if (! $user->can('students.view')) {
            return false;
        }

        if ($user->can('reports.view-all')) {
            return true;
        }

        return $user->hasRole('guru-kelas')
            && $user->teacher_id
            && $student->schoolClass()->where('homeroom_teacher_id', $user->teacher_id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->can('students.create');
    }

    public function update(User $user): bool
    {
        return $user->can('students.update');
    }

    public function delete(User $user): bool
    {
        return $user->can('students.delete');
    }

    public function import(User $user): bool
    {
        return $user->can('students.import');
    }
}
