<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Services\GameService;

/** Passe la question en gagnant des points (Débugueur : +1, Fullstack : +2). */
class SkipEffect implements RoleEffect
{
    public function __construct(private readonly int $points) {}

    public function label(): ?string
    {
        return 'Skip +'.$this->points;
    }

    public function canUse(Game $game): bool
    {
        return true;
    }

    public function apply(Game $game, GameService $service): string
    {
        $service->skipCurrentQuestion($game, $this->points);

        return "Question passée : +{$this->points} point".($this->points > 1 ? 's' : '').'.';
    }
}
