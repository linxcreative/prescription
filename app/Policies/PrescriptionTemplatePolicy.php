<?php

namespace App\Policies;

use App\Models\PrescriptionTemplate;
use App\Models\User;

class PrescriptionTemplatePolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function create(User $user): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }

    public function update(User $user, PrescriptionTemplate $template): bool
    {
        if ($user->isAdmin()) return true;
        return $template->doctor_id === $user->id && !$template->is_global;
    }

    public function delete(User $user, PrescriptionTemplate $template): bool
    {
        if ($user->isAdmin()) return true;
        return $template->doctor_id === $user->id && !$template->is_global;
    }

    public function duplicate(User $user, PrescriptionTemplate $template): bool
    {
        return in_array($user->user_type, ['admin', 'doctor']);
    }
}
