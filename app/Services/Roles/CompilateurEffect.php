<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Services\GameService;

/** Affiche l'indice de la question (1 fois par question). */
class CompilateurEffect implements RoleEffect
{
    public function label(): ?string
    {
        return 'Indice';
    }

    public function canUse(Game $game): bool
    {
        return ! $game->hint_shown;
    }

    public function apply(Game $game, GameService $service): string
    {
        $game->hint_shown = true;

        return 'Indice débloqué.';
    }
}
