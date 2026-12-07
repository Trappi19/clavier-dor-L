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
            DevCommands::register('tailscale funnel 8000', 'funnel');
            DevCommands::except('vite');
        }
    }
}
