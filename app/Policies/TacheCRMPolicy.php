<?php

namespace App\Policies;

use App\Models\TacheCRM;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TacheCRMPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function view(User $user, TacheCRM $tache): bool
    {
        return $user->hasRole('admin') || $tache->owner_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('employee');
    }

    public function update(User $user, TacheCRM $tache): bool
    {
        return $user->hasRole('admin') || $tache->owner_id === $user->id;
    }

    public function delete(User $user, TacheCRM $tache): bool
    {
        return $user->hasRole('admin') || $tache->owner_id === $user->id;
    }
}
