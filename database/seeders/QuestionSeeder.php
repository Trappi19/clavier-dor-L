<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Importe les questions depuis database/data/questions.json
 * (données de la BDD Unity, fusionnées et corrigées).
 */
class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('data/questions.json')),
            true,
            flags: JSON_THROW_ON_ERROR
        );

        $themeIds = Theme::pluck('id', 'position'); // position => id

        DB::transaction(function () use ($data, $themeIds) {
            Question::query()->delete();

            foreach ($data as $q) {
                Question::create([
                    'theme_id' => $themeIds[$q['theme']],
                    'type' => $q['type'],
                    'text' => $q['text'],
                    'choice1' => $q['choices'][0],
                    'choice2' => $q['choices'][1],
                    'choice3' => $q['choices'][2],
                    'choice4' => $q['choices'][3],
                    'correct_choice' => $q['correct'],
                    'hint' => $q['hint'],
                ]);
            }
        });
    }
}
