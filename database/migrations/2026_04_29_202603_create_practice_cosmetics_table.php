<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_cosmetics', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->unique()->constrained('players')->cascadeOnDelete();
            $table->boolean('fly')->default(false);
            $table->foreignId('cape_id')->nullable()->constrained('practice_capes')->nullOnDelete();
            $table->foreignId('tag_id')->nullable()->constrained('practice_tags')->nullOnDelete();
            $table->foreignId('potion_color_id')->nullable()->constrained('practice_potion_colors')->nullOnDelete();
            $table->foreignId('kill_effect_id')->nullable()->constrained('practice_kill_effects')->nullOnDelete();
            $table->foreignId('kill_message_id')->nullable()->constrained('practice_kill_messages')->nullOnDelete();
            $table->foreignId('trophy_id')->nullable()->constrained('practice_trophies')->nullOnDelete();
            $table->foreignId('fog_id')->nullable()->constrained('practice_fogs')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_cosmetics');
    }
};
