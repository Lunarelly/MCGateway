<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->unique()->constrained('players')->cascadeOnDelete();
            $table->boolean('scoreboard')->default(true);
            $table->boolean('cps')->default(false);
            $table->boolean('auto_sprint')->default(false);
            $table->boolean('lightning_kill')->default(true);
            $table->boolean('no_hurt_cam')->default(false);
            $table->boolean('reach')->default(false);
            $table->boolean('direct_messages')->default(true);
            $table->boolean('arena_respawn')->default(false);
            $table->boolean('hide_non_opponents')->default(false);
            $table->boolean('display_device_icons')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_settings');
    }
};
