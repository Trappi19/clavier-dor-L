<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PodiumController;
use App\Http\Resources\RoleResource;
use App\Http\Resources\ThemeResource;
use App\Models\Game;
use App\Models\Role;
use App\Models\Theme;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Données de référence : rôles, thèmes, podium. */
class CatalogController extends Controller
{
    public function roles(): AnonymousResourceCollection
    {
        return RoleResource::collection(Role::orderBy('id')->get());
    }

    public function themes(): AnonymousResourceCollection
    {
        return ThemeResource::collection(Theme::orderBy('position')->get());
    }

    public function podium(): JsonResponse
    {
        $games = Game::topScores(PodiumController::LIMIT)->get();

        return response()->json([
            'data' => $games->values()->map(fn (Game $game, int $i) => [
                'rank' => $i + 1,
                'game_id' => $game->id,
                'player_name' => $game->player_name,
                'user_name' => $game->user->name,
                'role' => $game->role?->name,
                'total_score' => $game->total_score,
                'finished_at' => $game->finished_at,
            ]),
        ]);
    }
}
