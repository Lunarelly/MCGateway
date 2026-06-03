<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table): void {
            $table->id();
            $table->string('xuid')->unique();
            $table->string('nickname');
            $table->string('ip');
            $table->string('device_id');
            $table->unsignedTinyInteger('device_os');
            $table->string('device_model')->nullable();
            $table->timestamps();

            $table->foreignId('rank_id')->nullable()->constrained('ranks')->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('player_id')->nullable()->unique()->constrained('players')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropForeign(['player_id']);
            $table->dropUnique(['player_id']);
            $table->dropColumn('player_id');
        });

        Schema::dropIfExists('players');
    }
};
