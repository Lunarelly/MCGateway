<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_ip_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->string('ip');
            $table->timestamps();

            $table->unique(['player_id', 'ip']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_ip_records');
    }
};
