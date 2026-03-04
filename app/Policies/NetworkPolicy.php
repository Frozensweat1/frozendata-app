<?php

namespace App\Policies;

use App\Models\Network;
use App\Models\User;

class NetworkPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function update(User $user, Network $network): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Network $network): bool
    {
        return $user->hasRole('admin');
    }
}
