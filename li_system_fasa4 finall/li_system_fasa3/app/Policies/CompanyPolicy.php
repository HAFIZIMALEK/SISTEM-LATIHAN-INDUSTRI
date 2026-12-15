<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

/** Semua pengguna log masuk boleh lihat/cadang syarikat; hanya kakitangan kemas kini/padam. */
class CompanyPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Company $company): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    /** Hantar emel kepada PIC: kakitangan, atau pelajar yang pernah memohon di syarikat ini */
    public function contact(User $user, Company $company): bool
    {
        if ($user->isStaff()) {
            return true;
        }

        return $user->student !== null
            && $company->placements()->where('student_id', $user->student->id)->exists();
    }

    public function update(User $user, Company $company): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->isStaff();
    }
}
