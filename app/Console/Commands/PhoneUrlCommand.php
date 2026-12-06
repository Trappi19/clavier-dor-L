<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

/** Affiche les adresses à saisir dans l'app mobile sur un vrai téléphone. */
#[Signature('app:phone-url {--port=8000}')]
#[Description("Adresses du serveur à saisir dans l'app mobile")]
class PhoneUrlCommand extends Command
{
    public function handle(): int
    {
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
}
