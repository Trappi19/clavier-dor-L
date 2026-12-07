<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicModeTest extends TestCase
{
    use RefreshDatabase;

    public function test_links_are_https_when_served_through_tailscale_funnel(): void
    {
        $this->withoutVite();

        // Funnel transmet en HTTP avec l'hôte public *.ts.net
        $html = $this->get('http://mon-pc.tail1234.ts.net/connexion')->assertOk()->getContent();

        $this->assertStringContainsString('action="https://mon-pc.tail1234.ts.net/connexion"', $html);
        $this->assertStringNotContainsString('http://mon-pc.tail1234.ts.net', $html);
    }

    public function test_links_stay_http_in_local(): void
    {
        $this->withoutVite();
        $html = $this->get('http://localhost:8000/connexion')->getContent();
        $this->assertStringContainsString('action="http://localhost:8000/connexion"', $html);
    }
}
