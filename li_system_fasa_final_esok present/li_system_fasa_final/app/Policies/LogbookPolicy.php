<?php

namespace App\Policies;

use App\Models\Logbook;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class LogbookPolicy
{
    public function update(User $user, Logbook $logbook): Response
    {
        $allowed = app(PlacementPolicy::class)->createLogbook($user, $logbook->placement);

        if ($allowed->denied()) {
            return $allowed;
        }

        return $logbook->status === 'submitted' && $logbook->sv_verified_at === null
            ? Response::allow()
            : Response::deny('Logbook yang telah disahkan tidak boleh diubah.');
    }

    public function delete(User $user, Logbook $logbook): Response
    {
        return $this->update($user, $logbook);
    }

    /** Aliran: pelajar isi -> SV sahkan -> koordinator sahkan */
    public function verify(User $user, Logbook $logbook): Response
    {
        if (! $logbook->placement->isCoordinatedBy($user)) {
            return Response::deny();
        }

        return $logbook->status === 'verified' || $logbook->svCleared()
            ? Response::allow()
            : Response::deny('Logbook ini perlu disahkan oleh SV syarikat dahulu.');
    }
}
