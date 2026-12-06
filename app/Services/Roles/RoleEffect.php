<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Services\GameService;

/**
 * Effet d'un rôle (pattern Strategy).
 * Chaque rôle définit le libellé de son bouton d'action, ses conditions d'utilisation
 * et ce qu'il fait. Les quotas (par thème / par partie) sont gérés par GameService.
 */
interface RoleEffect
{
    /** Libellé du bouton d'action (ex. "Skip", "Indice"). Null = pas de bouton. */
    public function label(): ?string;

    /** Conditions propres au rôle, en plus des quotas. */
    public function canUse(Game $game): bool;

    /**
     * Applique l'effet. Retourne un message à afficher au joueur.
     */
    public function apply(Game $game, GameService $service): string;
}
