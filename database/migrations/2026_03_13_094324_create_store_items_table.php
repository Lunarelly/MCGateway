<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_items', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->float('price');
        });

        DB::table('store_items')->insert([
            [
                'name' => 'unban',
                'display_name' => 'Unban',
                'price' => 250.0
            ],
            [
                'name' => 'unmute',
                'display_name' => 'Unmute',
                'price' => 100.0
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_items');
    }
};
