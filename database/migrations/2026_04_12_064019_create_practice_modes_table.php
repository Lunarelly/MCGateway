<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_modes', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->boolean('ranked');
        });

        DB::table('practice_modes')->insert([
            [
                'name' => 'no_debuff',
                'display_name' => 'No Debuff',
                'ranked' => true
            ],
            [
                'name' => 'gapple',
                'display_name' => 'GApple',
                'ranked' => true
            ],
            [
                'name' => 'mid_fight',
                'display_name' => 'Mid Fight',
                'ranked' => true
            ],
            [
                'name' => 'fist',
                'display_name' => 'Fist',
                'ranked' => true
            ],
            [
                'name' => 'soup',
                'display_name' => 'Soup',
                'ranked' => true
            ],
            [
                'name' => 'combo',
                'display_name' => 'Combo',
                'ranked' => true
            ],
            [
                'name' => 'resistance',
                'display_name' => 'Resistance',
                'ranked' => false
            ],
            [
                'name' => 'boxing',
                'display_name' => 'Boxing',
                'ranked' => true
            ],
            [
                'name' => 'sumo',
                'display_name' => 'Sumo',
                'ranked' => true
            ],
            [
                'name' => 'mlg_rush',
                'display_name' => 'MLG Rush',
                'ranked' => true
            ],
            [
                'name' => 'fireball_fight',
                'display_name' => 'Fireball Fight',
                'ranked' => true
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_modes');
    }
};
