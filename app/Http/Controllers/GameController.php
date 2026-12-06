<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Question;
use App\Models\Role;
use App\Models\Theme;
use App\Services\GameService;
use Barryvdh\DomPDF\Facade\Pdf;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GameController extends Controller
{
    public function __construct(private readonly GameService $games) {}

    /** Parties en cours + historique du joueur. */
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('games.index', [
            'inProgress' => $user->games()->inProgress()->with('role')->latest('updated_at')->get(),
            'finished' => $user->games()->finished()->with('role')->latest('finished_at')->paginate(10),
        ]);
    }

    /** Nouvelle partie : pseudo + choix du rôle. */
    public function create(Request $request): View
    {
        return view('games.create', [
            'roles' => Role::orderBy('id')->get(),
            'defaultName' => $request->user()->name,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'player_name' => ['required', 'string', 'max:50'],
            'role_id' => ['required', Rule::exists('roles', 'id')->where('is_available', true)],
        ], [
            'role_id.required' => 'Choisis un rôle.',
        ]);

        $game = $this->games->start($request->user(), $data['player_name'], Role::findOrFail($data['role_id']));

        return redirect()->route('games.show', $game);
    }

    /** Écran de jeu : question, retour sur la réponse, fin de thème ou résultats. */
    public function show(Game $game): View|RedirectResponse
    {
        if ($game->isFinished()) {
            return redirect()->route('games.results', $game);
        }

        $game->load(['role', 'currentQuestion']);
        $theme = Theme::where('position', $game->current_theme)->first();

        if ($feedback = session('feedback')) {
            return view('games.feedback', [
                'game' => $game,
                'theme' => $theme,
                'feedback' => $feedback,
                'question' => Question::find($feedback['question_id']),
            ]);
        }

        if ($game->isThemeCompleted()) {
            return view('games.theme-end', [
                'game' => $game,
                'theme' => $theme,
                'themeScore' => $game->theme_scores[$game->current_theme - 1],
                'correctCount' => $game->answers()->where('theme_position', $game->current_theme)->where('is_correct', true)->count(),
            ]);
        }

        $effect = $this->games->roleEffect($game);

        return view('games.play', [
            'game' => $game,
            'theme' => $theme,
            'question' => $game->currentQuestion,
            'actionLabel' => $effect->label(),
            'remainingUses' => $this->games->remainingUses($game),
            'canUseRole' => $this->games->canUseRole($game),
        ]);
    }

    public function answer(Request $request, Game $game): RedirectResponse
    {
        $data = $request->validate([
            'choice' => ['required', 'integer', 'between:1,4'],
            'question_id' => ['required', 'integer'],
        ]);

        // Double envoi / retour arrière : la question n'est plus celle affichée
        if ((int) $data['question_id'] !== $game->current_question_id) {
            return redirect()->route('games.show', $game);
        }

        return $this->attempt($game, function () use ($game, $data) {
            $result = $this->games->answer($game, (int) $data['choice']);

            return redirect()->route('games.show', $game)->with('feedback', $result);
        });
    }

    /** Bouton d'action du rôle. */
    public function action(Game $game): RedirectResponse
    {
        return $this->attempt($game, function () use ($game) {
            $message = $this->games->useRole($game);

            return redirect()->route('games.show', $game)->with('status', $message);
        });
    }

    public function nextTheme(Game $game): RedirectResponse
    {
        return $this->attempt($game, function () use ($game) {
            $this->games->nextTheme($game);

            return redirect()->route('games.show', $game);
        });
    }

    public function results(Game $game): View|RedirectResponse
    {
        if (! $game->isFinished()) {
            return redirect()->route('games.show', $game);
        }

        $game->load('role');

        $stats = $game->answers()
            ->selectRaw('theme_position, SUM(CASE WHEN is_correct THEN 1 ELSE 0 END) as correct')
            ->groupBy('theme_position')
            ->pluck('correct', 'theme_position');

        return view('games.results', [
            'game' => $game,
            'themes' => Theme::orderBy('position')->get(),
            'correctByTheme' => $stats,
        ]);
    }

    /** Export PDF des scores d'une partie terminée. */
    public function pdf(Game $game): Response|RedirectResponse
    {
        if (! $game->isFinished()) {
            return redirect()->route('games.show', $game);
        }

        $game->load(['role', 'user']);
        $answers = $game->answers()->with('question')->orderBy('id')->get()->groupBy('theme_position');

        $pdf = Pdf::loadView('games.pdf', [
            'game' => $game,
            'themes' => Theme::orderBy('position')->get(),
            'answers' => $answers,
        ])->setPaper('a4');

        $filename = 'clavier-dor-'.Str::slug($game->player_name).'-'.$game->finished_at->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    public function destroy(Game $game): RedirectResponse
    {
        $game->delete();

        return redirect()->route('games.index')->with('status', 'Partie supprimée.');
    }

    /** Exécute une action de jeu et transforme les erreurs métier en message. */
    private function attempt(Game $game, callable $callback): RedirectResponse
    {
        try {
            return $callback();
        } catch (DomainException $e) {
            return redirect()->route('games.show', $game)->with('error', $e->getMessage());
        }
    }
}
