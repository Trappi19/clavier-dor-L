<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Services\GameService;

/** Rôle sans action (ou pas encore implémenté). */
class NoEffect implements RoleEffect
{
    public function label(): ?string
    {
        return null;
    }

    public function canUse(Game $game): bool
    {
        return false;
    }

    public function apply(Game $game, GameService $service): string
    {
        return '';
    }
}
