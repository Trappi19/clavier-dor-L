<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['theme_id', 'type', 'text', 'choice1', 'choice2', 'choice3', 'choice4', 'correct_choice', 'hint'])]
#[Hidden(['correct_choice', 'hint'])] // jamais envoyés au client par défaut (API)
class Question extends Model
{
    public const TYPE_NORMAL = 'normal';
    public const TYPE_DIFFICILE = 'difficile';
    public const TYPE_SECOURS = 'secours';

    public function theme(): BelongsTo
    {
        return $this->belongsTo(Theme::class);
    }

    /** Les 4 choix indexés de 1 à 4. */
    public function choices(): array
    {
        return [
            1 => $this->choice1,
            2 => $this->choice2,
            3 => $this->choice3,
            4 => $this->choice4,
        ];
    }

    public function isCorrect(int $choice): bool
    {
        return $choice === $this->correct_choice;
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }
}
