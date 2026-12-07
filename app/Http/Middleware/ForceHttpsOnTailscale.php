<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Tailscale Funnel termine le HTTPS puis transmet la requête en HTTP à
 * php artisan serve : pour les visiteurs arrivant par *.ts.net, on génère
 * les liens (formulaires, redirections, CSS) en https.
 */
class ForceHttpsOnTailscale
{
    public function handle(Request $request, Closure $next): Response
    {
        if (str_ends_with($request->getHost(), '.ts.net')) {
            URL::forceScheme('https');
        }

        return $next($request);
    }
}
