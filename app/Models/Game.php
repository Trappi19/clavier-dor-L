<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id', 'role_id', 'player_name', 'status',
    'current_theme', 'question_ids', 'question_index', 'current_question_id', 'current_question_type',
    'hidden_choices', 'hint_shown', 'theme_uses', 'game_uses',
    'theme_scores', 'total_score', 'finished_at',
])]
class Game extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_FINISHED = 'finished';

    public const THEMES_COUNT = 5;
    public const QUESTIONS_PER_THEME = 20;
    public const BOSS_QUESTIONS = 3;

    protected $attributes = [
        'status' => self::STATUS_IN_PROGRESS,
        'current_theme' => 1,
        'question_index' => 0,
        'current_question_type' => 'normal',
        'hint_shown' => false,
        'theme_scores' => '[0,0,0,0,0]',
        'total_score' => 0,
    ];

    protected function casts(): array
    {
        return [
            'question_ids' => 'array',
            'hidden_choices' => 'array',
            'theme_uses' => 'array',
            'game_uses' => 'array',
            'theme_scores' => 'array',
            'hint_shown' => 'boolean',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function currentQuestion(): BelongsTo
    {
        return $this->belongsTo(Question::class, 'current_question_id');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(GameAnswer::class);
    }

    public function scopeInProgress(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_IN_PROGRESS);
    }

    public function scopeFinished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_FINISHED);
    }

    /** Meilleures parties terminées, tous joueurs confondus. */
    public function scopeTopScores(Builder $query, int $limit = 20): Builder
    {
        return $query->finished()
            ->with(['role', 'user'])
            ->orderByDesc('total_score')
            ->orderBy('finished_at')
            ->limit($limit);
    }

    public function isFinished(): bool
    {
        return $this->status === self::STATUS_FINISHED;
    }

    /** Numéro (1..20) de la question affichée dans le thème. */
    public function currentQuestionNumber(): int
    {
        return min($this->question_index + 1, self::QUESTIONS_PER_THEME);
    }

    /** Les 3 dernières questions du thème sont des boss (x2). */
    public function isBossQuestion(): bool
    {
        return self::QUESTIONS_PER_THEME - $this->question_index <= self::BOSS_QUESTIONS;
    }

    public function isThemeCompleted(): bool
    {
        return $this->question_index >= self::QUESTIONS_PER_THEME;
    }
}
