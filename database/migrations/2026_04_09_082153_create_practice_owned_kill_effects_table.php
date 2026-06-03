<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_owned_kill_effects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('kill_effect_id')->constrained('practice_kill_effects')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['player_id', 'kill_effect_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_owned_kill_effects');
    }
};
