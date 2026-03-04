<?php

namespace App\Policies;

use App\Models\Bundle;
use App\Models\User;

class BundlePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Bundle $bundle): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Bundle $bundle): bool
    {
        return $user->hasRole('admin');
    }
}
