<?php

namespace App\Providers;

use Illuminate\Foundation\DevCommands;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // "composer run dev:phone" : le serveur écoute sur le réseau local
        // pour que l'app mobile d'un vrai téléphone puisse joindre l'API.
        if ($host = env('DEV_SERVE_HOST')) {
            DevCommands::artisan("serve --host={$host}", 'server');
        }
    }
}
