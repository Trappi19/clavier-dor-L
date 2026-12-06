<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DebugMenuTest extends TestCase
{
    use RefreshDatabase;

    private Game $game;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutVite();

        $this->actingAs(User::first())->post('/parties', [
            'player_name' => 'Debug',
            'role_id' => Role::where('effect', 'hacker')->value('id'),
        ]);
        $this->game = Game::first();
    }

    private function debug(string $action)
    {
        return $this->post("/parties/{$this->game->id}/debug", ['action' => $action]);
    }

    public function test_debug_routes_are_404_when_disabled(): void
    {
        config(['game.debug_menu' => false]);
        $this->debug('correct')->assertNotFound();
        $this->get("/parties/{$this->game->id}")->assertDontSee('Finir le thème');
    }

    public function test_menu_is_shown_when_enabled(): void
    {
        config(['game.debug_menu' => true]);
        $this->get("/parties/{$this->game->id}")->assertSee('Finir le thème');
    }

    public function test_question_actions(): void
    {
        config(['game.debug_menu' => true]);

        $this->debug('correct');
        $this->assertSame(1, $this->game->fresh()->total_score);

        $this->debug('skip');
        $game = $this->game->fresh();
        $this->assertSame(2, $game->question_index);
        $this->assertSame(1, $game->total_score);
        $this->assertSame('debug', $game->answers()->latest('id')->value('action'));
    }

    public function test_finish_theme_and_game(): void
    {
        config(['game.debug_menu' => true]);

        $this->debug('theme-skip');
        $game = $this->game->fresh();
        $this->assertTrue($game->isThemeCompleted());
        $this->assertSame(0, $game->total_score);

        $this->debug('game-correct');
        $game = $this->game->fresh();
        $this->assertTrue($game->isFinished());
        $this->assertSame(4 * 23, $game->total_score);
        $this->get("/parties/{$game->id}/pdf")->assertOk();
    }
}
