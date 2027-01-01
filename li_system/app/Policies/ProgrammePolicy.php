<?php

namespace App\Policies;

use App\Models\Programme;
use App\Models\User;

/** Pengurusan programme: admin sistem sahaja. */
class ProgrammePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Programme $programme): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Programme $programme): bool
    {
        return $user->isAdmin();
    }
}
