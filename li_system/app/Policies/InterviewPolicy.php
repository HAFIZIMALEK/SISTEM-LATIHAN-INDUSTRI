<?php

namespace App\Policies;

use App\Models\Interview;
use App\Models\User;

/** Temu bual SV: admin dan koordinator yang menyelia penempatan itu sahaja. Pelajar tidak boleh melihat rekod. */
class InterviewPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Interview $interview): bool
    {
        return $interview->placement->isCoordinatedBy($user);
    }

    public function update(User $user, Interview $interview): bool
    {
        return $this->view($user, $interview);
    }
}
