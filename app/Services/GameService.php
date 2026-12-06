<?php

namespace App\Services;

use App\Models\Game;
use App\Models\GameAnswer;
use App\Models\Question;
use App\Models\Role;
use App\Models\Theme;
use App\Models\User;
use App\Services\Roles\RoleEffect;
use App\Services\Roles\RoleEffectFactory;
use DomainException;
use Illuminate\Support\Facades\DB;

/**
 * Toute la logique du jeu Clavier d'Or.
 * Utilisé par les controllers web ET par l'API mobile.
 * Chaque action sauvegarde la partie (sauvegarde automatique).
 */
class GameService
{
    /** Type de question « rejouée » par le rôle Cache. */
    public const TYPE_CACHE = 'cache';

    // ------------------------------------------------------------------
    //  Cycle de vie de la partie
    // ------------------------------------------------------------------

    public function start(User $user, string $playerName, Role $role): Game
    {
        if (! $role->is_available) {
            throw new DomainException("Ce rôle n'est pas disponible.");
        }

        return DB::transaction(function () use ($user, $playerName, $role) {
            $game = $user->games()->create([
                'player_name' => $playerName,
                'role_id' => $role->id,
                'theme_scores' => array_fill(0, Game::THEMES_COUNT, 0),
                'game_uses' => [],
            ]);

            $this->startTheme($game, 1);

            return $game;
        });
    }

    /** Passe au thème suivant, ou termine la partie après le 5e thème. */
    public function nextTheme(Game $game): void
    {
        $this->ensureInProgress($game);

        if (! $game->isThemeCompleted()) {
            throw new DomainException("Le thème en cours n'est pas terminé.");
        }

        if ($game->current_theme >= Game::THEMES_COUNT) {
            $this->finish($game);

            return;
        }

        $this->startTheme($game, $game->current_theme + 1);
    }

    private function startTheme(Game $game, int $position): void
    {
        $theme = Theme::where('position', $position)->firstOrFail();

        $ids = Question::query()
            ->where('theme_id', $theme->id)
            ->ofType(Question::TYPE_NORMAL)
            ->inRandomOrder()
            ->limit(Game::QUESTIONS_PER_THEME)
            ->pluck('id')
            ->all();

        if (count($ids) < Game::QUESTIONS_PER_THEME) {
            throw new DomainException("Pas assez de questions pour le thème {$theme->name}.");
        }

        $game->fill([
            'current_theme' => $position,
            'question_ids' => $ids,
            'question_index' => 0,
            'theme_uses' => [],
        ]);

        $this->setCurrentQuestion($game, $ids[0], Question::TYPE_NORMAL);
        $game->save();
    }

    private function finish(Game $game): void
    {
        $game->fill([
            'status' => Game::STATUS_FINISHED,
            'current_question_id' => null,
            'finished_at' => now(),
        ]);
        $game->save();
    }

    // ------------------------------------------------------------------
    //  Réponses
    // ------------------------------------------------------------------

    /**
     * Le joueur répond à la question affichée.
     *
     * @return array{correct: bool, correct_choice: int, chosen_choice: int, points: int, question_id: int}
     */
    public function answer(Game $game, int $choice): array
    {
        $this->ensureQuestionPending($game);

        if (in_array($choice, $game->hidden_choices ?? [], true)) {
            throw new DomainException('Cette réponse a été retirée.');
        }

        $question = $game->currentQuestion;
        $type = $game->current_question_type;
        $isCorrect = $question->isCorrect($choice);
        $points = $this->pointsFor($game, $type, $isCorrect);

        $this->recordAnswer($game, 'answer', $choice, $isCorrect, $points);
        $this->advance($game, $points);

        return [
            'correct' => $isCorrect,
            'correct_choice' => $question->correct_choice,
            'chosen_choice' => $choice,
            'points' => $points,
            'question_id' => $question->id,
        ];
    }

    /**
     * Barème :
     *  - Cache : +1 si juste
     *  - DevOps (difficile) : +3 si juste, -1 si faux
     *  - Normale / secours : +1, ou +2 sur une question Boss
     */
    public function pointsFor(Game $game, string $type, bool $isCorrect): int
    {
        return match (true) {
            $type === Question::TYPE_DIFFICILE => $isCorrect ? 3 : -1,
            ! $isCorrect => 0,
            $type === self::TYPE_CACHE => 1,
            $game->isBossQuestion() => 2,
            default => 1,
        };
    }

    /** Utilisé par les rôles Débugueur / Fullstack. */
    public function skipCurrentQuestion(Game $game, int $points): void
    {
        $this->recordAnswer($game, 'skip', null, false, $points);
        $this->advance($game, $points, save: false);
    }

    /** Utilisé par les rôles DevOps / Multi Langage / Cache. */
    public function replaceCurrentQuestion(Game $game, Question $question, string $type): void
    {
        $this->setCurrentQuestion($game, $question->id, $type);
    }

    private function recordAnswer(Game $game, string $action, ?int $choice, bool $isCorrect, int $points): void
    {
        GameAnswer::create([
            'game_id' => $game->id,
            'question_id' => $game->current_question_id,
            'theme_position' => $game->current_theme,
            'question_number' => $game->currentQuestionNumber(),
            'question_type' => $game->current_question_type,
            'action' => $action,
            'chosen_choice' => $choice,
            'is_correct' => $isCorrect,
            'is_boss' => $game->isBossQuestion(),
            'points' => $points,
        ]);
    }

    /** Ajoute les points puis passe à la question suivante (sauvegarde auto). */
    private function advance(Game $game, int $points, bool $save = true): void
    {
        $scores = $game->theme_scores;
        $scores[$game->current_theme - 1] += $points;

        $game->theme_scores = $scores;
        $game->total_score = array_sum($scores);
        $game->question_index++;

        if ($game->isThemeCompleted()) {
            $game->current_question_id = null;
            $game->hidden_choices = null;
            $game->hint_shown = false;
        } else {
            $this->setCurrentQuestion($game, $game->question_ids[$game->question_index], Question::TYPE_NORMAL);
        }

        if ($save) {
            $game->save();
        }
    }

    private function setCurrentQuestion(Game $game, int $questionId, string $type): void
    {
        $game->current_question_id = $questionId;
        $game->current_question_type = $type;
        $game->hidden_choices = null;
        $game->hint_shown = false;
        $game->unsetRelation('currentQuestion');
    }

    // ------------------------------------------------------------------
    //  Rôles
    // ------------------------------------------------------------------

    public function roleEffect(Game $game): RoleEffect
    {
        return RoleEffectFactory::make($game->role);
    }

    /** Utilisations restantes de l'action du rôle (par thème ou par partie). */
    public function remainingUses(Game $game): int
    {
        $role = $game->role;

        if ($role === null) {
            return 0;
        }

        if ($role->uses_per_game !== null) {
            return max(0, $role->uses_per_game - ($game->game_uses[$role->effect] ?? 0));
        }

        if ($role->uses_per_theme !== null) {
            return max(0, $role->uses_per_theme - ($game->theme_uses[$role->effect] ?? 0));
        }

        return 0;
    }

    public function canUseRole(Game $game): bool
    {
        return $game->status === Game::STATUS_IN_PROGRESS
            && ! $game->isThemeCompleted()
            && $this->remainingUses($game) > 0
            && $this->roleEffect($game)->canUse($game);
    }

    /** Déclenche l'action du rôle. Retourne le message pour le joueur. */
    public function useRole(Game $game): string
    {
        $this->ensureQuestionPending($game);

        if (! $this->canUseRole($game)) {
            throw new DomainException("L'action du rôle n'est pas disponible.");
        }

        return DB::transaction(function () use ($game) {
            $effect = $game->role->effect;

            // Le compteur est incrémenté avant l'effet : un skip change de question
            $themeUses = $game->theme_uses ?? [];
            $gameUses = $game->game_uses ?? [];
            $themeUses[$effect] = ($themeUses[$effect] ?? 0) + 1;
            $gameUses[$effect] = ($gameUses[$effect] ?? 0) + 1;
            $game->theme_uses = $themeUses;
            $game->game_uses = $gameUses;

            $message = $this->roleEffect($game)->apply($game, $this);
            $game->save();

            return $message;
        });
    }

    // ------------------------------------------------------------------
    //  Debug (tests manuels) — voir config/game.php
    // ------------------------------------------------------------------

    /** Répond juste ou passe la question en cours (0 pt, marquée "debug"). */
    public function debugQuestion(Game $game, bool $correct): void
    {
        $this->ensureQuestionPending($game);

        if ($correct) {
            $this->answer($game, $game->currentQuestion->correct_choice);

            return;
        }

        $this->recordAnswer($game, 'debug', null, false, 0);
        $this->advance($game, 0);
    }

    /** Termine le thème en cours (bonnes réponses ou 0 point). */
    public function debugFinishTheme(Game $game, bool $correct): void
    {
        DB::transaction(function () use ($game, $correct) {
            while (! $game->isThemeCompleted()) {
                $this->debugQuestion($game, $correct);
            }
        });
    }

    /** Termine toute la partie (bonnes réponses ou 0 point). */
    public function debugFinishGame(Game $game, bool $correct): void
    {
        DB::transaction(function () use ($game, $correct) {
            while (! $game->isFinished()) {
                $this->debugFinishTheme($game, $correct);
                $this->nextTheme($game);
            }
        });
    }

    // ------------------------------------------------------------------
    //  Gardes
    // ------------------------------------------------------------------

    private function ensureInProgress(Game $game): void
    {
        if ($game->isFinished()) {
            throw new DomainException('Cette partie est terminée.');
        }
    }

    private function ensureQuestionPending(Game $game): void
    {
        $this->ensureInProgress($game);

        if ($game->isThemeCompleted() || $game->current_question_id === null) {
            throw new DomainException('Aucune question en attente.');
        }
    }
}
