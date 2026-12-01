<?php

namespace App\Policies;

use App\Models\Evento;
use App\Models\User;

class EventoPolicy
{
    /** Apenas o dono/organizador do evento pode moderar. */
    public function moderate(User $user, Evento $evento): bool
    {
        return $evento->user_id !== null && $user->id === $evento->user_id;
    }
}
