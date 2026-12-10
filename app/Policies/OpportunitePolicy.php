<?php

namespace App\Policies;

use App\Models\Opportunite;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OpportunitePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function view(User $user, Opportunite $opportunite): bool
    {
        return $user->hasRole('admin') || $opportunite->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function update(User $user, Opportunite $opportunite): bool
    {
        return $user->hasRole('admin') || $opportunite->owner_id === $user->id;
    }

    public function delete(User $user, Opportunite $opportunite): bool
    {
        return $user->hasRole('admin'); // Only admins delete opportunities
    }
}
