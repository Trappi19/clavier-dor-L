<?php

namespace App\Services\Roles;

use App\Models\Game;
use App\Models\Question;
use App\Services\GameService;

/**
 * Remplace la question affichée :
 *  - DevOps        → question difficile du thème (+3 / -1)
 *  - Multi Langage → question de secours dans une autre langue
 *  - Cache         → question déjà répondue dans la partie (+1)
 */
class ReplaceQuestionEffect implements RoleEffect
{
    public function __construct(
        private readonly string $type,
        private readonly string $label,
        private readonly string $message,
    ) {}

    public function label(): ?string
    {
        return $this->label;
    }

    public function canUse(Game $game): bool
    {
        // On ne remplace qu'une question normale (pas de remplacement en chaîne)
        return $game->current_question_type === Question::TYPE_NORMAL
            && $this->findReplacement($game) !== null;
    }

    public function apply(Game $game, GameService $service): string
    {
        $service->replaceCurrentQuestion($game, $this->findReplacement($game), $this->type);

        return $this->message;
    }

    private function findReplacement(Game $game): ?Question
    {
        if ($this->type === GameService::TYPE_CACHE) {
            $answeredIds = $game->answers()
                ->where('question_id', '!=', $game->current_question_id)
                ->pluck('question_id')
                ->unique();

            return $answeredIds->isEmpty()
                ? null
                : Question::find($answeredIds->random());
        }

        return Question::query()
            ->where('theme_id', $game->currentQuestion->theme_id)
            ->ofType($this->type)
            ->inRandomOrder()
            ->first();
    }
}
