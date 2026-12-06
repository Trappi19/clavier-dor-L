<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Les routes de debug n'existent pas (404) hors environnement local. */
class EnsureDebugMenuEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('game.debug_menu'), 404);

        return $next($request);
    }
}
