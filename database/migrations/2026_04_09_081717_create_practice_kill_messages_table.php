<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_kill_messages', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
        });

        DB::table('practice_kill_messages')->insert([
            [
                'name' => 'test',
                'display_name' => 'Test'
            ],
            // and so on...,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_kill_messages');
    }
};
