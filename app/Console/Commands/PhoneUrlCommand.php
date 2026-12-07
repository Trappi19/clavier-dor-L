<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use App\Support\TailscaleFunnel;

/** Affiche les adresses à saisir dans l'app mobile sur un vrai téléphone. */
#[Signature('app:phone-url {--port=8000} {--public : Adresse publique Tailscale Funnel}')]
#[Description("Adresses du serveur à saisir dans l'app mobile")]
class PhoneUrlCommand extends Command
{
    public function handle(): int
    {
        if ($this->option('public')) {
            return $this->showPublicUrl();
        }

        $ips = collect(gethostbynamel(gethostname()) ?: [])
            // 127.x = la machine elle-même, 169.254.x = adresse auto sans réseau
            ->reject(fn (string $ip) => str_starts_with($ip, '127.') || str_starts_with($ip, '169.254.'))
            ->values();

        $this->newLine();
        $this->line('  <fg=black;bg=yellow> APP MOBILE </> Adresse du serveur à saisir sur le téléphone :');
        $this->newLine();

        if ($ips->isEmpty()) {
            $this->warn('  Aucune IP trouvée : utilise ipconfig pour trouver celle du PC.');
        }

        foreach ($ips as $ip) {
            $hint = match (true) {
                str_starts_with($ip, '100.') => '(Tailscale)',
                str_starts_with($ip, '192.168.56.') => '(VirtualBox, ignorer)',
                default => '(réseau local / Wi-Fi)',
            };
            $this->line("  → <options=bold>http://{$ip}:{$this->option('port')}</> {$hint}");
        }

        $this->newLine();
        $this->line('  Le téléphone doit être sur le même réseau (ou sur Tailscale).');
        $this->newLine();

        return self::SUCCESS;
    }

    /** Adresse publique https://<machine>.<tailnet>.ts.net (Tailscale Funnel). */
    private function showPublicUrl(): int
    {
        $dns = TailscaleFunnel::dnsName();

        $this->newLine();
        if ($dns === null) {
            $this->warn('  Tailscale introuvable ou déconnecté : lance Tailscale puis réessaie.');
            $this->newLine();

            return self::FAILURE;
        }

        $target = TailscaleFunnel::existingTarget();
        $port = TailscaleFunnel::existingLocalPort();

        // Funnel existant vers autre chose qu'un port local : impossible de le partager
        if ($target !== null && $port === null) {
            $this->error("  Un Funnel existe déjà sur https://{$dns} → {$target}");
            $this->line('  Supprime-le puis relance :  <options=bold>tailscale funnel reset</>');
            $this->newLine();

            return self::FAILURE;
        }

        $this->line('  <fg=black;bg=yellow> EN PUBLIC </> Site et app mobile accessibles par tout le monde :');
        $this->newLine();
        $this->line("  → <options=bold>https://{$dns}</>");
        $this->newLine();
        $this->line('  Site : ouvre cette adresse dans n\'importe quel navigateur.');
        $this->line('  App mobile : saisis-la dans « Adresse du serveur ».');

        if ($port !== null) {
            $this->line("  Funnel existant réutilisé → Laravel sur le port <options=bold>{$port}</> (rien d'autre ne doit l'utiliser).");
            $this->line('  Ctrl+C arrête Laravel ; le Funnel reste configuré (502 tant que Laravel est arrêté).');
        } else {
            $this->line('  Ctrl+C arrête tout, y compris l\'accès public.');
        }
        $this->newLine();

        return self::SUCCESS;
    }
}
