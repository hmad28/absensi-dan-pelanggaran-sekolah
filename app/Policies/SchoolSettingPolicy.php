<?php

namespace App\Policies;

use App\Models\User;

class SchoolSettingPolicy
{
    public function update(User $user): bool
    {
        return $user->can('settings.manage');
    }
}
