<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('theme_id')->constrained()->cascadeOnDelete();
            $table->string('type', 20)->default('normal'); // normal | difficile | secours
            $table->text('text');
            $table->string('choice1', 150);
            $table->string('choice2', 150);
            $table->string('choice3', 150);
            $table->string('choice4', 150);
            $table->unsignedTinyInteger('correct_choice'); // 1..4
            $table->text('hint')->nullable();
            $table->timestamps();

            $table->index(['theme_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
