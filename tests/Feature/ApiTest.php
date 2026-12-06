<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function token(): string
    {
        return $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password',
            'device_name' => 'tests',
        ])->assertOk()->json('token');
    }

    private function api(): self
    {
        return $this->withToken($this->token());
    }

    private function startGame(string $effect = 'hacker'): array
    {
        return $this->postJson('/api/games', [
            'player_name' => 'Mobile',
            'role_id' => Role::where('effect', $effect)->value('id'),
        ])->assertCreated()->json('data');
    }

    private function correctChoice(int $gameId): int
    {
        return Game::find($gameId)->currentQuestion->correct_choice;
    }

    public function test_register_login_me_logout(): void
    {
        $token = $this->postJson('/api/register', [
            'name' => 'Sevan',
            'email' => 'mobile@example.com',
            'password' => 'motdepasse',
            'password_confirmation' => 'motdepasse',
        ])->assertCreated()->assertJsonPath('user.email', 'mobile@example.com')->json('token');

        $this->withToken($token)->getJson('/api/me')->assertOk()->assertJsonPath('data.name', 'Sevan');
        $this->withToken($token)->postJson('/api/logout')->assertOk();

        $this->app['auth']->forgetGuards();
        $this->withToken($token)->getJson('/api/me')->assertUnauthorized();
    }

    public function test_wrong_password_and_no_token(): void
    {
        $this->postJson('/api/login', ['email' => 'test@example.com', 'password' => 'faux'])
            ->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->getJson('/api/games')->assertUnauthorized();
    }

    public function test_catalog(): void
    {
        $this->getJson('/api/roles')->assertOk()->assertJsonCount(9, 'data');
        $this->getJson('/api/themes')->assertOk()->assertJsonCount(5, 'data')
            ->assertJsonPath('data.0.color', '#3B72F0');
    }

    public function test_game_state_never_leaks_the_answer(): void
    {
        $this->api();
        $game = $this->startGame();

        $this->assertSame(1, $game['question_number']);
        $this->assertCount(4, $game['question']['choices']);
        $this->assertArrayNotHasKey('correct_choice', $game['question']);
        $this->assertStringNotContainsString('correct_choice', json_encode($game));
        $this->assertSame('Hack', $game['role_action']['label']);
    }

    public function test_answer_action_and_full_theme(): void
    {
        $this->api();
        $game = $this->startGame('hacker');
        $id = $game['id'];

        // Action du rôle : 2 choix cachés
        $res = $this->postJson("/api/games/{$id}/action")->assertOk();
        $hidden = collect($res->json('game.question.choices'))->where('hidden', true);
        $this->assertCount(2, $hidden);

        // Bonne réponse
        $res = $this->postJson("/api/games/{$id}/answer", [
            'choice' => $this->correctChoice($id),
            'question_id' => $game['question']['id'],
        ])->assertOk()->assertJsonPath('result.correct', true)->assertJsonPath('result.points', 1);
        $this->assertSame(2, $res->json('game.question_number'));

        // Double envoi de la même question → 409
        $this->postJson("/api/games/{$id}/answer", [
            'choice' => 1, 'question_id' => $game['question']['id'],
        ])->assertStatus(409);

        // Thème suivant refusé tant que le thème n'est pas fini → 422
        $this->postJson("/api/games/{$id}/next-theme")->assertUnprocessable();

        for ($i = 0; $i < 19; $i++) {
            $state = $this->getJson("/api/games/{$id}")->json('data');
            $this->postJson("/api/games/{$id}/answer", [
                'choice' => $this->correctChoice($id),
                'question_id' => $state['question']['id'],
            ])->assertOk();
        }

        $this->getJson("/api/games/{$id}")->assertJsonPath('data.theme_completed', true)
            ->assertJsonPath('data.question', null)
            ->assertJsonPath('data.theme_scores.0', 23);

        $this->postJson("/api/games/{$id}/next-theme")->assertOk()
            ->assertJsonPath('data.current_theme.position', 2);

        $this->getJson("/api/games/{$id}/results")->assertOk()
            ->assertJsonPath('themes.0.correct', 20)
            ->assertJsonPath('themes.0.points', 23);

        $this->getJson('/api/games?status=in_progress')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_cannot_touch_other_users_game(): void
    {
        $other = User::create(['name' => 'Autre', 'email' => 'autre@example.com', 'password' => 'password']);
        $game = $this->actingAs($other, 'sanctum')->postJson('/api/games', [
            'player_name' => 'X', 'role_id' => Role::where('effect', 'hacker')->value('id'),
        ])->json('data');

        $this->app['auth']->forgetGuards();
        $this->withToken($this->token())->getJson("/api/games/{$game['id']}")->assertForbidden();
        $this->deleteJson("/api/games/{$game['id']}")->assertForbidden();
    }

    public function test_config_and_debug_endpoint(): void
    {
        config(['game.debug_menu' => false]);
        $this->getJson('/api/config')->assertOk()->assertJsonPath('debug_menu', false);

        $this->api();
        $game = $this->startGame();
        $this->postJson("/api/games/{$game['id']}/debug", ['action' => 'correct'])->assertNotFound();

        config(['game.debug_menu' => true]);
        $this->getJson('/api/config')->assertJsonPath('debug_menu', true);
        $this->postJson("/api/games/{$game['id']}/debug", ['action' => 'theme-correct'])->assertOk()
            ->assertJsonPath('data.theme_completed', true)
            ->assertJsonPath('data.total_score', 23);
        $this->postJson("/api/games/{$game['id']}/debug", ['action' => 'game-skip'])->assertOk()
            ->assertJsonPath('data.status', 'finished');
    }

    public function test_delete_game_and_podium(): void
    {
        $this->api();
        $game = $this->startGame();
        $this->deleteJson("/api/games/{$game['id']}")->assertNoContent();
        $this->assertDatabaseMissing('games', ['id' => $game['id']]);
        $this->getJson('/api/podium')->assertOk()->assertJsonPath('data', []);
    }
}
