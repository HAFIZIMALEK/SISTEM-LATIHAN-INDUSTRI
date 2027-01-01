<?php

namespace App\Policies;

use App\Models\ResumeCertificate;
use App\Models\User;

/**
 * Sijil: hanya pemilik, koordinator yang menyelia program pelajar, dan admin boleh melihat.
 * Hanya pemilik boleh memuat naik dan memadam.
 */
class ResumeCertificatePolicy
{
    private function ownerUserId(ResumeCertificate $certificate): ?int
    {
        return $certificate->resume?->student?->user_id;
    }

    public function create(User $user): bool
    {
        return $user->isStudent() && $user->student !== null;
    }

    public function view(User $user, ResumeCertificate $certificate): bool
    {
        return $this->ownerUserId($certificate) === $user->id
            || $certificate->resume->student->isCoordinatedBy($user);
    }

    public function delete(User $user, ResumeCertificate $certificate): bool
    {
        return $this->ownerUserId($certificate) === $user->id;
    }
}
