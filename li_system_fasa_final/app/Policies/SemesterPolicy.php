<?php

namespace App\Policies;

use App\Models\Semester;
use App\Models\User;

/** Pengurusan semester: admin sistem sahaja. */
class SemesterPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Semester $semester): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Semester $semester): bool
    {
        return $user->isAdmin();
    }
}
