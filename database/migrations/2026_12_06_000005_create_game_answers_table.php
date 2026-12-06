<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('question_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('theme_position');               // 1..5
            $table->unsignedTinyInteger('question_number');              // 1..20 dans le thème
            $table->string('question_type', 20);                         // normal | difficile | secours | cache
            $table->string('action', 10)->default('answer');             // answer | skip
            $table->unsignedTinyInteger('chosen_choice')->nullable();    // 1..4, null si skip
            $table->boolean('is_correct')->default(false);
            $table->boolean('is_boss')->default(false);
            $table->smallInteger('points')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_answers');
    }
};
