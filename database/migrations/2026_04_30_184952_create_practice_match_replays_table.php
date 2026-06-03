<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_match_replays', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('match_id')->unique()->constrained('practice_matches')->cascadeOnDelete();
            $table->longText('replay')->charset('binary');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_match_replays');
    }
};
