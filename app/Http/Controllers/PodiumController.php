<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PodiumController extends Controller
{
    public const LIMIT = 20;

    public function __invoke(Request $request): View
    {
        return view('podium', [
            'games' => Game::topScores(self::LIMIT)->get(),
            'myBest' => $request->user()->games()->finished()->max('total_score'),
        ]);
    }
}
