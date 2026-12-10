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

        return $logbook->status === 'submitted'
            ? Response::allow()
            : Response::deny('Logbook yang telah disahkan tidak boleh diubah.');
    }

    public function delete(User $user, Logbook $logbook): Response
    {
        return $this->update($user, $logbook);
    }

    public function verify(User $user, Logbook $logbook): bool
    {
        return $logbook->placement->isCoordinatedBy($user);
    }
}
