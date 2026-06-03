<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_tag_rarities', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
        });

        DB::table('practice_tag_rarities')->insert([
            [
                'name' => 'common',
                'display_name' => 'Common'
            ],
            [
                'name' => 'rare',
                'display_name' => 'Rare'
            ],
            [
                'name' => 'epic',
                'display_name' => 'Epic'
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_tag_rarities');
    }
};
