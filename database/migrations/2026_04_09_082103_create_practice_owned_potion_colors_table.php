<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_owned_potion_colors', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('potion_color_id')->constrained('practice_potion_colors')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['player_id', 'potion_color_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_owned_potion_colors');
    }
};
