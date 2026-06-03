<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_potion_colors', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->unsignedTinyInteger('color_r');
            $table->unsignedTinyInteger('color_g');
            $table->unsignedTinyInteger('color_b');
        });

        DB::table('practice_potion_colors')->insert([
            [
                'name' => 'red',
                'display_name' => 'Red',
                'color_r' => 255,
                'color_g' => 0,
                'color_b' => 0
            ],
            [
                'name' => 'dark_red',
                'display_name' => 'Dark Red',
                'color_r' => 139,
                'color_g' => 0,
                'color_b' => 0
            ],
            [
                'name' => 'blue',
                'display_name' => 'Blue',
                'color_r' => 0,
                'color_g' => 0,
                'color_b' => 255
            ],
            [
                'name' => 'light_blue',
                'display_name' => 'Light Blue',
                'color_r' => 0,
                'color_g' => 255,
                'color_b' => 255
            ],
            [
                'name' => 'green',
                'display_name' => 'Green',
                'color_r' => 0,
                'color_g' => 255,
                'color_b' => 0
            ],
            [
                'name' => 'purple',
                'display_name' => 'Purple',
                'color_r' => 153,
                'color_g' => 50,
                'color_b' => 204
            ],
            [
                'name' => 'yellow',
                'display_name' => 'Yellow',
                'color_r' => 255,
                'color_g' => 255,
                'color_b' => 0
            ],
            [
                'name' => 'white',
                'display_name' => 'White',
                'color_r' => 255,
                'color_g' => 255,
                'color_b' => 255
            ],
            [
                'name' => 'black',
                'display_name' => 'Black',
                'color_r' => 0,
                'color_g' => 0,
                'color_b' => 0
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_potion_colors');
    }
};
