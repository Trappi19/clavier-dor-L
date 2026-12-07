<?php

namespace App\Providers;

use App\Support\TailscaleFunnel;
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
        // Seulement pour "php artisan dev" (pas pour serve / queue lancés ensuite)
        if (! $this->app->runningConsoleCommand('dev')) {
            return;
        }

        if ($host = env('DEV_SERVE_HOST')) {
            DevCommands::artisan("serve --host={$host}", 'server');
            DevCommands::except('vite');
        }

        if (env('DEV_FUNNEL')) {
            // Un Funnel existe déjà vers un port local (ex. 8080) : on le réutilise
            // en lançant Laravel sur ce port. Sinon on ouvre un Funnel vers 8000,
            // fermé par Ctrl+C. Port imposé : s'il est pris, le serveur échoue au
            // lieu de passer en silence sur le suivant (Funnel répondrait 502).
            $existing = TailscaleFunnel::existingLocalPort();
            $port = $existing ?? TailscaleFunnel::DEFAULT_PORT;

            DevCommands::artisan("serve --host=127.0.0.1 --port={$port}", 'server');
            if ($existing === null) {
                DevCommands::register("tailscale funnel http://127.0.0.1:{$port}", 'funnel');
            }
            DevCommands::except('vite');
        }
    }
}
