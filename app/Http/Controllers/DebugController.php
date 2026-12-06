<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Services\GameService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Menu de debug pour tester rapidement une partie. */
class DebugController extends Controller
{
    public function __construct(private readonly GameService $games) {}

    public function __invoke(Request $request, Game $game): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:correct,skip,theme-correct,theme-skip,game-correct,game-skip'],
        ]);

        try {
            match ($data['action']) {
                'correct' => $this->games->debugQuestion($game, true),
                'skip' => $this->games->debugQuestion($game, false),
                'theme-correct' => $this->games->debugFinishTheme($game, true),
                'theme-skip' => $this->games->debugFinishTheme($game, false),
                'game-correct' => $this->games->debugFinishGame($game, true),
                'game-skip' => $this->games->debugFinishGame($game, false),
            };
        } catch (DomainException $e) {
            return redirect()->route('games.show', $game)->with('error', $e->getMessage());
        }

        return redirect()->route('games.show', $game)->with('status', '[Debug] '.$data['action']);
    }
}
