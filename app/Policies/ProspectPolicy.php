<?php

namespace App\Policies;

use App\Models\Prospect;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProspectPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function view(User $user, Prospect $prospect): bool
    {
        return $user->hasRole('admin') || $prospect->created_by === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function update(User $user, Prospect $prospect): bool
    {
        return $user->hasRole('admin') || $prospect->created_by === $user->id;
    }

    public function delete(User $user, Prospect $prospect): bool
    {
        return $user->hasRole('admin') || $prospect->created_by === $user->id;
    }
}
