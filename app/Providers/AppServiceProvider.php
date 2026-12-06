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
        // pour que le téléphone (app mobile ET navigateur) puisse joindre le site.
        // Les assets sont compilés (npm run build) au lieu du serveur Vite,
        // qui ne serait joignable qu'en localhost depuis le PC.
        if ($host = env('DEV_SERVE_HOST')) {
            DevCommands::artisan("serve --host={$host}", 'server');
            DevCommands::except('vite');
        }
    }
}
