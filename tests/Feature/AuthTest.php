<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/parties')->assertRedirect('/connexion');
    }

    public function test_user_can_register(): void
    {
        $this->post('/inscription', [
            'name' => 'Sevan',
            'email' => 'sevan@example.com',
            'password' => 'motdepasse',
            'password_confirmation' => 'motdepasse',
        ])->assertRedirect('/');

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', ['email' => 'sevan@example.com']);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::create(['name' => 'Test', 'email' => 't@example.com', 'password' => 'password']);

        $this->post('/connexion', ['email' => 't@example.com', 'password' => 'mauvais'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->post('/connexion', ['email' => 't@example.com', 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $this->post('/deconnexion')->assertRedirect('/connexion');
        $this->assertGuest();
    }

    public function test_pages_render(): void
    {
        $this->get('/')->assertOk()->assertSee("Clavier");
        $this->get('/connexion')->assertOk();
        $this->get('/inscription')->assertOk();
        $this->get('/regles')->assertOk();
    }
}
