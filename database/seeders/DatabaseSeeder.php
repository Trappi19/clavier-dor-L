<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ThemeSeeder::class,
            RoleSeeder::class,
            QuestionSeeder::class,
        ]);

        // Compte de test : test@example.com / password
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test', 'password' => 'password']
        );
    }
}
