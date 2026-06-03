<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_player_quests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('quest_id')->constrained('practice_quests')->cascadeOnDelete();
            $table->json('progress_data')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->timestamps();

            $table->unique(['player_id', 'quest_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_player_quests');
    }
};
