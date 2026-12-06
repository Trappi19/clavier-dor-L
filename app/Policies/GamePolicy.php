<?php

namespace App\Policies;

use App\Models\Game;
use App\Models\User;

/** Un joueur ne peut voir / jouer / supprimer que ses propres parties. */
class GamePolicy
{
    public function view(User $user, Game $game): bool
    {
        return $game->user_id === $user->id;
    }

    public function update(User $user, Game $game): bool
    {
        return $game->user_id === $user->id;
    }

    public function delete(User $user, Game $game): bool
    {
        return $game->user_id === $user->id;
    }
}
