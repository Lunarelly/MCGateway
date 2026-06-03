<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_matches', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('mode_id')->constrained('practice_modes')->cascadeOnDelete();
            $table->foreignId('winner_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('loser_id')->constrained('players')->cascadeOnDelete();
            $table->boolean('ranked')->default(false);
            $table->unsignedInteger('winner_elo')->nullable();
            $table->unsignedInteger('loser_elo')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_matches');
    }
};
