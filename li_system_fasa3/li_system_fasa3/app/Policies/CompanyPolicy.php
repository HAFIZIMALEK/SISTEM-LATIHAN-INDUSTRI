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

    public function update(User $user, Company $company): bool
    {
        return $user->isStaff();
    }

    public function delete(User $user, Company $company): bool
    {
        return $user->isStaff();
    }
}
