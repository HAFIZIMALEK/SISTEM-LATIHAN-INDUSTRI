<?php

namespace App\Policies;

use App\Models\Placement;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PlacementPolicy
{
    private function owns(User $user, Placement $placement): bool
    {
        return $user->student && $placement->student_id === $user->student->id;
    }

    public function viewAny(User $user): bool
    {
        return $user->isStaff() || $user->isStudent();
    }

    public function view(User $user, Placement $placement): bool
    {
        return $placement->isCoordinatedBy($user) || $this->owns($user, $placement);
    }

    public function create(User $user): Response
    {
        if (! $user->isStudent() || ! $user->student) {
            return Response::deny('Hanya pelajar boleh membuat permohonan.');
        }

        return $user->student->hasCompleteResume()
            ? Response::allow()
            : Response::deny('Lengkapkan resume anda (100%) sebelum membuat permohonan.');
    }

    public function update(User $user, Placement $placement): Response
    {
        if (! $this->owns($user, $placement)) {
            return Response::deny();
        }

        return $placement->status === 'pending'
            ? Response::allow()
            : Response::deny('Permohonan yang telah disemak tidak boleh diubah.');
    }

    public function delete(User $user, Placement $placement): Response
    {
        return $placement->isCoordinatedBy($user) ? Response::allow() : $this->update($user, $placement);
    }

    /** Pelajar hanya boleh muat turun Surat LI selepas permohonan diluluskan */
    public function downloadLetter(User $user, Placement $placement): Response
    {
        if (! $this->view($user, $placement)) {
            return Response::deny();
        }

        return $placement->isCoordinatedBy($user) || $placement->status === 'approved'
            ? Response::allow()
            : Response::deny('Surat LI hanya boleh dimuat turun selepas permohonan diluluskan.');
    }

    /** Pelajar pemilik boleh emel syarikat selepas memuat turun surat LI */
    public function email(User $user, Placement $placement): Response
    {
        if (! $this->owns($user, $placement)) {
            return Response::deny();
        }

        if ($placement->status !== 'approved') {
            return Response::deny('Emel hanya boleh dihantar selepas permohonan diluluskan.');
        }

        return $placement->letter_downloaded_at
            ? Response::allow()
            : Response::deny('Muat turun Surat LI (PDF) dahulu sebelum menghantar emel.');
    }

    public function review(User $user, Placement $placement): bool
    {
        return $placement->isCoordinatedBy($user);
    }

    /** Logbook hanya boleh dilihat oleh pemilik dan kakitangan */
    public function viewLogbooks(User $user, Placement $placement): bool
    {
        return $this->view($user, $placement);
    }

    /** Logbook hanya boleh diisi oleh pemilik selepas penempatan diluluskan */
    public function createLogbook(User $user, Placement $placement): Response
    {
        if (! $this->owns($user, $placement)) {
            return Response::deny();
        }

        return $placement->status === 'approved'
            ? Response::allow()
            : Response::deny('Logbook hanya boleh diisi selepas penempatan diluluskan.');
    }
}
