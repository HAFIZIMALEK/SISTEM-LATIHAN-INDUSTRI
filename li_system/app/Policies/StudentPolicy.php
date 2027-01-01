<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;

/** Pengurusan pelajar: kakitangan sahaja. Koordinator dihadkan kepada program yang diselia. */
class StudentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isStaff();
    }

    public function view(User $user, Student $student): bool
    {
        return $student->isCoordinatedBy($user);
    }

    public function viewResume(User $user, Student $student): bool
    {
        return $student->isCoordinatedBy($user);
    }

    public function delete(User $user, Student $student): bool
    {
        return $student->isCoordinatedBy($user);
    }
}
