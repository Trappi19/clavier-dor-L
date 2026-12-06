<?php

namespace Database\Seeders;

use App\Models\Theme;
use Illuminate\Database\Seeder;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        $themes = ['Culture générale', 'Musique', 'Cinéma', 'Sport', 'Géographie'];

        foreach ($themes as $index => $name) {
            Theme::updateOrCreate(['position' => $index + 1], ['name' => $name]);
        }
    }
}
