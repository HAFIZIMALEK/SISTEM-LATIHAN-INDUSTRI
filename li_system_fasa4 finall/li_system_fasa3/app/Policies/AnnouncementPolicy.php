<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

/** Semua pengguna boleh membaca pengumuman; hanya kakitangan menulis. Koordinator hanya urus pengumuman sendiri. */
class AnnouncementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || ($user->isCoordinator() && $announcement->user_id === $user->id);
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $this->update($user, $announcement);
    }
}
