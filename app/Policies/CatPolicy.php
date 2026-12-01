<?php

namespace App\Policies;

use App\Models\Cat;
use App\Models\User;

class CatPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('pengguna');
    }

    public function create(User $user): bool
    {
        return $user->hasRole('pengguna');
    }

    public function update(User $user, Cat $cat): bool
    {
        return $cat->user_id === $user->id;
    }

    public function delete(User $user, Cat $cat): bool
    {
        return $cat->user_id === $user->id;
    }
}