<?php

namespace App\Support;

use Illuminate\Support\Facades\Process;

/**
 * Lecture de la configuration Tailscale (pour composer run dev:public).
 */
class TailscaleFunnel
{
    public const DEFAULT_PORT = 8000;

    /** Nom public de la machine : gmymmufle.tail156261.ts.net */
    public static function dnsName(): ?string
    {
        $status = Process::run('tailscale status --json');
        if (! $status->successful()) {
            return null;
        }

        $dns = rtrim(json_decode($status->output(), true)['Self']['DNSName'] ?? '', '.');

        return $dns !== '' ? $dns : null;
    }

    /** Cible du Funnel déjà configuré sur le port 443 (ex. "http://127.0.0.1:8080"), ou null. */
    public static function existingTarget(): ?string
    {
        $status = Process::run('tailscale funnel status --json');
        $config = $status->successful() ? json_decode($status->output(), true) : null;

        foreach ($config['Web'] ?? [] as $host => $web) {
            if (str_ends_with($host, ':443')) {
                $handler = $web['Handlers']['/'] ?? reset($web['Handlers']) ?: [];

                return $handler['Proxy'] ?? $handler['Path'] ?? $handler['Text'] ?? 'autre service';
            }
        }

        return null;
    }

    /** Port local du Funnel existant s'il proxifie vers cette machine (localhost / 127.0.0.1). */
    public static function existingLocalPort(): ?int
    {
        $target = self::existingTarget();

        if ($target !== null && preg_match('#^(?:https?://)?(?:127\.0\.0\.1|localhost):(\d+)/?$#', $target, $m)) {
            return (int) $m[1];
        }

        return null;
    }
}
