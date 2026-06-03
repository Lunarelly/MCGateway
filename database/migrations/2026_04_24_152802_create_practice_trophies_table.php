<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_trophies', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->string('colored_name');
        });

        DB::table('practice_trophies')->insert([
            [
                'name' => 'test_trophy',
                'display_name' => 'Test Trophy',
                'colored_name' => '§eTest Trophy'
            ],
            // and so on...
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_trophies');
    }
};
