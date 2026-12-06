<?php

namespace Tests\Feature;

use App\Models\Game;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use App\Services\GameService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GameTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->withoutVite();
        $this->user = User::where('email', 'test@example.com')->first();
    }

    private function role(string $effect): Role
    {
        return Role::where('effect', $effect)->first();
    }

    private function newGame(string $effect = 'hacker'): Game
    {
        $this->actingAs($this->user)->post('/parties', [
            'player_name' => 'Sevan',
            'role_id' => $this->role($effect)->id,
        ]);

        return Game::latest('id')->first();
    }

    private function correctChoice(Game $game): int
    {
        return $game->fresh()->currentQuestion->correct_choice;
    }

    private function answer(Game $game, int $choice)
    {
        return $this->post("/parties/{$game->id}/reponse", [
            'choice' => $choice,
            'question_id' => $game->fresh()->current_question_id,
        ]);
    }

    public function test_start_game_creates_20_questions_for_theme_1(): void
    {
        $game = $this->newGame();

        $this->assertSame(1, $game->current_theme);
        $this->assertCount(20, $game->question_ids);
        $this->assertCount(20, array_unique($game->question_ids));
        $this->assertSame($game->question_ids[0], $game->current_question_id);
        $this->get("/parties/{$game->id}")->assertOk()->assertSee($game->currentQuestion->text);
    }

    public function test_unavailable_role_is_rejected(): void
    {
        $this->actingAs($this->user)->post('/parties', [
            'player_name' => 'Sevan',
            'role_id' => $this->role('espion')->id,
        ])->assertSessionHasErrors('role_id');
    }

    public function test_scoring_normal_and_boss(): void
    {
        $game = $this->newGame();

        // 17 questions normales justes = 17 pts, puis 3 boss justes = 6 pts
        for ($i = 0; $i < 20; $i++) {
            $this->answer($game, $this->correctChoice($game))->assertRedirect("/parties/{$game->id}");
        }

        $game->refresh();
        $this->assertTrue($game->isThemeCompleted());
        $this->assertSame(23, $game->theme_scores[0]);
        $this->assertSame(3, $game->answers()->where('is_boss', true)->count());
        $this->get("/parties/{$game->id}")->assertSee('Bonne réponse'); // retour sur la dernière réponse
        $this->get("/parties/{$game->id}")->assertSee('Thème terminé');
    }

    public function test_wrong_answer_gives_zero_and_feedback(): void
    {
        $game = $this->newGame();
        $wrong = $this->correctChoice($game) % 4 + 1;

        $this->answer($game, $wrong)->assertSessionHas('feedback', fn ($f) => $f['correct'] === false);
        $this->assertSame(0, $game->fresh()->total_score);
        $this->get("/parties/{$game->id}")->assertSee('Mauvaise réponse');
    }

    public function test_double_submit_is_ignored(): void
    {
        $game = $this->newGame();
        $firstQuestion = $game->current_question_id;
        $this->answer($game, 1);

        $this->post("/parties/{$game->id}/reponse", ['choice' => 1, 'question_id' => $firstQuestion]);
        $this->assertSame(1, $game->answers()->count());
    }

    public function test_full_game_until_results(): void
    {
        $game = $this->newGame('fullstack');

        for ($theme = 1; $theme <= 5; $theme++) {
            for ($i = 0; $i < 20; $i++) {
                $this->answer($game, $this->correctChoice($game));
            }
            $this->post("/parties/{$game->id}/theme-suivant");
        }

        $game->refresh();
        $this->assertTrue($game->isFinished());
        $this->assertSame(115, $game->total_score);
        $this->get("/parties/{$game->id}")->assertRedirect("/parties/{$game->id}/resultats");
        $this->get("/parties/{$game->id}/resultats")->assertOk()->assertSee('115');
        $this->get('/parties')->assertOk()->assertSee('Historique');

        $this->get('/podium')->assertOk()->assertSee('Sevan')->assertSee('115');

        $pdf = $this->get("/parties/{$game->id}/pdf");
        $pdf->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertStringStartsWith('%PDF', $pdf->getContent());
        file_put_contents(storage_path('app/test-export.pdf'), $pdf->getContent());
    }

    public function test_pdf_is_not_available_before_the_end(): void
    {
        $game = $this->newGame();
        $this->get("/parties/{$game->id}/pdf")->assertRedirect("/parties/{$game->id}");
    }

    public function test_cannot_access_other_users_game(): void
    {
        $game = $this->newGame();
        $other = User::create(['name' => 'Autre', 'email' => 'autre@example.com', 'password' => 'password']);

        $this->actingAs($other)->get("/parties/{$game->id}")->assertForbidden();
        $this->actingAs($other)->post("/parties/{$game->id}/reponse", ['choice' => 1, 'question_id' => 1])->assertForbidden();
        $this->actingAs($other)->get("/parties/{$game->id}/pdf")->assertForbidden();
    }

    // ---------------------------------------------------------------- Rôles

    public function test_debugger_skip_once_per_theme(): void
    {
        $game = $this->newGame('debugger');

        $this->post("/parties/{$game->id}/action")->assertSessionHas('status');
        $game->refresh();
        $this->assertSame(1, $game->total_score);
        $this->assertSame(1, $game->question_index);

        $this->post("/parties/{$game->id}/action")->assertSessionHas('error');
        $this->assertSame(1, $game->fresh()->question_index);
    }

    public function test_fullstack_skip_once_per_game(): void
    {
        $game = $this->newGame('fullstack');
        $this->post("/parties/{$game->id}/action");
        $this->assertSame(2, $game->fresh()->total_score);

        for ($i = 0; $i < 19; $i++) {
            $this->answer($game, $this->correctChoice($game));
        }
        $this->post("/parties/{$game->id}/theme-suivant");

        // Thème 2 : plus d'utilisation possible
        $this->post("/parties/{$game->id}/action")->assertSessionHas('error');
    }

    public function test_hacker_hides_two_wrong_answers_twice_per_theme(): void
    {
        $game = $this->newGame('hacker');
        $this->post("/parties/{$game->id}/action");

        $game->refresh();
        $this->assertCount(2, $game->hidden_choices);
        $this->assertNotContains($game->currentQuestion->correct_choice, $game->hidden_choices);

        // Pas deux fois sur la même question
        $this->post("/parties/{$game->id}/action")->assertSessionHas('error');

        // Réponse retirée refusée
        $this->answer($game, $game->hidden_choices[0])->assertSessionHas('error');

        $this->answer($game, $this->correctChoice($game));
        $this->post("/parties/{$game->id}/action")->assertSessionHas('status');
        $this->answer($game, $this->correctChoice($game));
        $this->post("/parties/{$game->id}/action")->assertSessionHas('error'); // quota 2/thème
    }

    public function test_compilateur_shows_hint(): void
    {
        $game = $this->newGame('compilateur');
        $this->post("/parties/{$game->id}/action");

        $game->refresh();
        $this->assertTrue($game->hint_shown);
        $this->get("/parties/{$game->id}")->assertSee($game->currentQuestion->hint);
        $this->post("/parties/{$game->id}/action")->assertSessionHas('error'); // 1 par question
    }

    public function test_devops_question_gives_3_or_minus_1(): void
    {
        $game = $this->newGame('devops');
        $this->post("/parties/{$game->id}/action");

        $game->refresh();
        $this->assertSame('difficile', $game->current_question_type);
        $this->assertSame(Question::TYPE_DIFFICILE, $game->currentQuestion->type);

        $this->answer($game, $this->correctChoice($game));
        $this->assertSame(3, $game->fresh()->total_score);

        $service = app(GameService::class);
        $this->assertSame(-1, $service->pointsFor($game->fresh(), 'difficile', false));
    }

    public function test_multi_langage_replaces_with_secours_question(): void
    {
        $game = $this->newGame('multi_langage');
        $this->post("/parties/{$game->id}/action");

        $game->refresh();
        $this->assertSame('secours', $game->current_question_type);
        $this->assertSame($game->currentQuestion->theme->position, 1);
    }

    public function test_cache_needs_an_answered_question_and_gives_1_point(): void
    {
        $game = $this->newGame('cache');

        // Aucune question répondue : impossible
        $this->post("/parties/{$game->id}/action")->assertSessionHas('error');

        $this->answer($game, $this->correctChoice($game));
        $answeredId = $game->answers()->first()->question_id;

        $this->post("/parties/{$game->id}/action")->assertSessionHas('status');
        $game->refresh();
        $this->assertSame('cache', $game->current_question_type);
        $this->assertSame($answeredId, $game->current_question_id);

        $this->answer($game, $this->correctChoice($game));
        $this->assertSame(2, $game->fresh()->total_score);
    }

    public function test_game_can_be_deleted(): void
    {
        $game = $this->newGame();
        $this->delete("/parties/{$game->id}")->assertRedirect('/parties');
        $this->assertModelMissing($game);
    }
}
