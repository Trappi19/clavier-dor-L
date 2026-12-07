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
        $this->configureDevCommands();
    }

    /**
     * Adapte "composer run dev" selon le mode :
     *  - dev:phone  → serveur sur le réseau local (DEV_SERVE_HOST)
     *  - dev:public → site public via Tailscale Funnel (DEV_FUNNEL)
     * Dans les deux cas les assets sont compilés (npm run build) au lieu du serveur
     * Vite, qui ne serait joignable qu'en localhost depuis le PC.
     */
    private function configureDevCommands(): void
    {
        if ($host = env('DEV_SERVE_HOST')) {
            DevCommands::artisan("serve --host={$host}", 'server');
            DevCommands::except('vite');
        }

        if (env('DEV_FUNNEL')) {
            // Port imposé : si 8000 est déjà pris, le serveur échoue au lieu de
            // passer en silence sur 8001 (Funnel répondrait alors 502).
            DevCommands::artisan('serve --host=127.0.0.1 --port=8000', 'server');
            DevCommands::register('tailscale funnel http://127.0.0.1:8000', 'funnel');
            DevCommands::except('vite');
        }
    }
}
