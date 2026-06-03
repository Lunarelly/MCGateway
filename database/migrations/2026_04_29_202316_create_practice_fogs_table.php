<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_fogs', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->string('key');
        });

        DB::table('practice_fogs')->insert([
            [
                'name' => 'warped_forest',
                'display_name' => 'Warped Forest',
                'key' => 'minecraft:fog_warped_forest'
            ],
            // and so on...
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_fogs');
    }
};
