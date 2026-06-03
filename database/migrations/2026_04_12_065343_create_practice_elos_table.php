<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_elos', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('mode_id')->constrained('practice_modes')->cascadeOnDelete();
            $table->unsignedInteger('amount')->default(1000);
            $table->timestamps();

            $table->unique(['player_id', 'mode_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_elos');
    }
};
