<?php

namespace App\Http\Resources;

use App\Models\Theme;
use App\Services\GameService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * État complet d'une partie pour l'app mobile.
 * La bonne réponse n'est jamais envoyée tant que la question est en attente.
 *
 * @mixin \App\Models\Game
 */
class GameResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $service = app(GameService::class);
        $theme = Theme::where('position', $this->current_theme)->first();
        $pending = ! $this->isFinished() && ! $this->isThemeCompleted() && $this->current_question_id;
        $effect = $service->roleEffect($this->resource);

        return [
            'id' => $this->id,
            'player_name' => $this->player_name,
            'status' => $this->status,
            'role' => $this->role ? new RoleResource($this->role) : null,
            'current_theme' => $theme ? new ThemeResource($theme) : null,
            'theme_completed' => $this->isThemeCompleted(),
            'question_number' => $this->currentQuestionNumber(),
            'questions_per_theme' => $this->resource::QUESTIONS_PER_THEME,
            'is_boss' => $pending && $this->isBossQuestion(),
            'theme_scores' => $this->theme_scores,
            'total_score' => $this->total_score,
            'question' => $pending ? $this->questionPayload() : null,
            'role_action' => $pending && $effect->label() ? [
                'label' => $effect->label(),
                'remaining' => $service->remainingUses($this->resource),
                'can_use' => $service->canUseRole($this->resource),
            ] : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'finished_at' => $this->finished_at,
        ];
    }

    private function questionPayload(): array
    {
        $question = $this->currentQuestion;
        $hidden = $this->hidden_choices ?? [];

        return [
            'id' => $question->id,
            'type' => $this->current_question_type, // normal | difficile | secours | cache
            'text' => $question->text,
            'choices' => collect($question->choices())->map(fn ($text, $index) => [
                'index' => $index,
                'text' => $text,
                'hidden' => in_array($index, $hidden, true),
            ])->values(),
            'hint' => $this->hint_shown ? ($question->hint ?: 'Aucun indice disponible.') : null,
        ];
    }
}
