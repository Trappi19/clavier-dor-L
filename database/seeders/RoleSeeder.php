<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Débugueur', 'effect' => 'debugger', 'uses_per_theme' => 1, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Passe une question et gagne 1 point (1 fois par thème).'],
            ['name' => 'Hacker', 'effect' => 'hacker', 'uses_per_theme' => 2, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Supprime 2 mauvaises réponses parmi les 4 (2 fois par thème).'],
            ['name' => 'Compilateur', 'effect' => 'compilateur', 'uses_per_theme' => 5, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Affiche un indice sur la question (5 fois par thème, 1 par question).'],
            ['name' => 'Cache', 'effect' => 'cache', 'uses_per_theme' => 1, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Remplace la question par une question déjà répondue, tous thèmes confondus. +1 si juste (1 fois par thème).'],
            ['name' => 'DevOps', 'effect' => 'devops', 'uses_per_theme' => 1, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Remplace la question par une question difficile : +3 si juste, -1 si faux (1 fois par thème).'],
            ['name' => 'Multi Langage', 'effect' => 'multi_langage', 'uses_per_theme' => 1, 'uses_per_game' => null, 'is_available' => true,
                'description' => 'Remplace la question par une question dans une autre langue (1 fois par thème).'],
            ['name' => 'Espion', 'effect' => 'espion', 'uses_per_theme' => null, 'uses_per_game' => null, 'is_available' => false,
                'description' => 'Voit la réponse à une question aléatoire pendant 5 secondes au début de la partie.'],
            ['name' => 'Frontend', 'effect' => 'frontend', 'uses_per_theme' => null, 'uses_per_game' => null, 'is_available' => false,
                'description' => "(Pas de bonus) Met les couleurs de l'interface aléatoires."],
            ['name' => 'Fullstack', 'effect' => 'fullstack', 'uses_per_theme' => null, 'uses_per_game' => 1, 'is_available' => true,
                'description' => 'Passe une question et gagne 2 points (1 fois par partie).'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['effect' => $role['effect']], $role);
        }
    }
}
