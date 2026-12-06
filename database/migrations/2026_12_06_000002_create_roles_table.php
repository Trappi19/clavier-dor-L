<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50)->unique();
            $table->string('effect', 30)->unique(); // clé de l'effet (debugger, hacker, ...)
            $table->string('description');
            $table->unsignedTinyInteger('uses_per_theme')->nullable();
            $table->unsignedTinyInteger('uses_per_game')->nullable();
            $table->boolean('is_available')->default(true); // false = pas encore implémenté
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
