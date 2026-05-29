<?php

namespace App\Policies;

use App\Models\User;

class SchoolClassPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('classes.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('classes.manage');
    }

    public function update(User $user): bool
    {
        return $user->can('classes.manage');
    }

    public function delete(User $user): bool
    {
        return $user->can('classes.manage');
    }
}
