<?php

namespace App\Services\Roles;

use App\Models\Question;
use App\Models\Role;
use App\Services\GameService;

class RoleEffectFactory
{
    public static function make(?Role $role): RoleEffect
    {
        if ($role === null || ! $role->is_available) {
            return new NoEffect;
        }

        return match ($role->effect) {
            'debugger' => new SkipEffect(1),
            'fullstack' => new SkipEffect(2),
            'hacker' => new HackerEffect,
            'compilateur' => new CompilateurEffect,
            'devops' => new ReplaceQuestionEffect(Question::TYPE_DIFFICILE, 'DevOps', 'Question difficile : +3 si juste, -1 si faux !'),
            'multi_langage' => new ReplaceQuestionEffect(Question::TYPE_SECOURS, 'Langue', 'Question remplacée par une question dans une autre langue.'),
            'cache' => new ReplaceQuestionEffect(GameService::TYPE_CACHE, 'Cache', 'Question déjà vue rejouée : +1 si juste.'),
            default => new NoEffect, // espion, frontend : plus tard
        };
    }
}
