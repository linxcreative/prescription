<?php

namespace App\Policies;

use App\Models\User;

class PrescriptionPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function view(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function create(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function update(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function delete(User $user): bool
    {
        return $user->isAdmin();
    }

    public function print(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }
}
