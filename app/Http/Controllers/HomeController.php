<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        if (! $request->user()) {
            return view('welcome', ['themes' => Theme::orderBy('position')->get()]);
        }

        $user = $request->user();

        return view('home', [
            'inProgressCount' => $user->games()->inProgress()->count(),
            'lastGame' => $user->games()->inProgress()->latest('updated_at')->first(),
            'bestScore' => $user->games()->finished()->max('total_score'),
        ]);
    }
}
