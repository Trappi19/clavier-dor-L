<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Services\GameService;

/** Retire 2 mauvaises réponses. */
class HackerEffect implements RoleEffect
{
    public function label(): ?string
    {
        return 'Hack';
    }

    public function canUse(Game $game): bool
    {
        return empty($game->hidden_choices);
    }

    public function apply(Game $game, GameService $service): string
    {
        $correct = $game->currentQuestion->correct_choice;
        $wrong = array_values(array_diff([1, 2, 3, 4], [$correct]));
        shuffle($wrong);

        $game->hidden_choices = array_slice($wrong, 0, 2);

        return 'Deux mauvaises réponses ont été retirées.';
    }
}
