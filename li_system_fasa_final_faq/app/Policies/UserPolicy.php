<?php

namespace App\Policies;

use App\Models\User;

/** Pengurusan akaun koordinator: admin sistem sahaja. */
class UserPolicy
{
    public function manageCoordinators(User $user): bool
    {
        return $user->isAdmin();
    }
}
