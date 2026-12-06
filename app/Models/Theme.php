<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'position'])]
class Theme extends Model
{
    /** Couleur d'aplat de chaque thème (par position). */
    public const COLORS = [
        1 => '#3B72F0', // Culture générale : bleu
        2 => '#A3E05F', // Musique : vert
        3 => '#FF6B6B', // Cinéma : rouge
        4 => '#5CC8F5', // Sport : bleu ciel
        5 => '#FFD23F', // Géographie : jaune
    ];

    public function color(): string
    {
        return self::COLORS[$this->position] ?? '#3B72F0';
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
