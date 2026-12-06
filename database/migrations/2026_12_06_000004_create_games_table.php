<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('role_id')->nullable()->constrained()->nullOnDelete();
            $table->string('player_name', 50);
            $table->string('status', 20)->default('in_progress'); // in_progress | finished

            // Progression
            $table->unsignedTinyInteger('current_theme')->default(1);    // position du thème 1..5
            $table->json('question_ids')->nullable();                     // ordre des questions du thème courant
            $table->unsignedTinyInteger('question_index')->default(0);   // nb de questions répondues dans le thème
            $table->foreignId('current_question_id')->nullable()->constrained('questions')->nullOnDelete();
            $table->string('current_question_type', 20)->default('normal'); // normal | difficile | secours | cache

            // État des rôles
            $table->json('hidden_choices')->nullable();                  // Hacker : choix grisés
            $table->boolean('hint_shown')->default(false);               // Compilateur : indice affiché
            $table->json('theme_uses')->nullable();                       // usages du rôle dans le thème
            $table->json('game_uses')->nullable();                        // usages du rôle dans la partie

            // Scores
            $table->json('theme_scores');                                 // [t1, t2, t3, t4, t5]
            $table->integer('total_score')->default(0);

            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
