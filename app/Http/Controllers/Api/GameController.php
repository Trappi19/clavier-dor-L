<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Http\Resources\ThemeResource;
use App\Models\Game;
use App\Models\Role;
use App\Models\Theme;
use App\Services\GameService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

/**
 * Jeu via l'API : mêmes règles que le site, grâce au GameService.
 * Les erreurs métier (DomainException) renvoient 422, cf. bootstrap/app.php.
 */
class GameController extends Controller
{
    public function __construct(private readonly GameService $games) {}

    /** ?status=in_progress|finished pour filtrer. */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = $request->user()->games()->with(['role', 'currentQuestion'])->latest('updated_at');

        if (in_array($request->query('status'), [Game::STATUS_IN_PROGRESS, Game::STATUS_FINISHED], true)) {
            $query->where('status', $request->query('status'));
        }

        return GameResource::collection($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'player_name' => ['required', 'string', 'max:50'],
            'role_id' => ['required', Rule::exists('roles', 'id')->where('is_available', true)],
        ]);

        $game = $this->games->start($request->user(), $data['player_name'], Role::findOrFail($data['role_id']));

        return (new GameResource($game->load(['role', 'currentQuestion'])))->response()->setStatusCode(201);
    }

    public function show(Game $game): GameResource
    {
        return new GameResource($game->load(['role', 'currentQuestion']));
    }

    public function answer(Request $request, Game $game): JsonResponse
    {
        $data = $request->validate([
            'choice' => ['required', 'integer', 'between:1,4'],
            'question_id' => ['required', 'integer'],
        ]);

        // Protection contre le double envoi : la question doit être celle affichée
        abort_if((int) $data['question_id'] !== $game->current_question_id, 409, 'La question a déjà changé.');

        $result = $this->games->answer($game, (int) $data['choice']);

        return response()->json([
            'result' => $result,
            'game' => new GameResource($game->fresh(['role', 'currentQuestion'])),
        ]);
    }

    public function action(Game $game): JsonResponse
    {
        $message = $this->games->useRole($game);

        return response()->json([
            'message' => $message,
            'game' => new GameResource($game->fresh(['role', 'currentQuestion'])),
        ]);
    }

    public function nextTheme(Game $game): GameResource
    {
        $this->games->nextTheme($game);

        return new GameResource($game->fresh(['role', 'currentQuestion']));
    }

    public function results(Game $game): JsonResponse
    {
        $correct = $game->answers()
            ->selectRaw('theme_position, SUM(CASE WHEN is_correct THEN 1 ELSE 0 END) as correct')
            ->groupBy('theme_position')
            ->pluck('correct', 'theme_position');

        return response()->json([
            'game' => new GameResource($game->load(['role', 'currentQuestion'])),
            'themes' => Theme::orderBy('position')->get()->map(fn (Theme $theme) => [
                ...(new ThemeResource($theme))->resolve(),
                'points' => $game->theme_scores[$theme->position - 1],
                'correct' => (int) ($correct[$theme->position] ?? 0),
            ]),
        ]);
    }

    /** Menu debug (local uniquement) : mêmes actions que sur le site. */
    public function debug(Request $request, Game $game): GameResource
    {
        $action = $request->validate([
            'action' => ['required', 'in:correct,skip,theme-correct,theme-skip,game-correct,game-skip'],
        ])['action'];

        match ($action) {
            'correct' => $this->games->debugQuestion($game, true),
            'skip' => $this->games->debugQuestion($game, false),
            'theme-correct' => $this->games->debugFinishTheme($game, true),
            'theme-skip' => $this->games->debugFinishTheme($game, false),
            'game-correct' => $this->games->debugFinishGame($game, true),
            'game-skip' => $this->games->debugFinishGame($game, false),
        };

        return new GameResource($game->fresh(['role', 'currentQuestion']));
    }

    public function destroy(Game $game): JsonResponse
    {
        $game->delete();

        return response()->json(null, 204);
    }
}
