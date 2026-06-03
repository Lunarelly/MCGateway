<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ranks', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->unsignedSmallInteger('priority');
            $table->string('color');
            $table->string('display_name');
            $table->string('colored_name');
            $table->boolean('purchasable')->default(false);
            $table->float('price')->nullable();
        });

        DB::table('ranks')->insert([
            [
                'name' => 'default',
                'priority' => 0,
                'color' => '§7',
                'display_name' => 'Default',
                'colored_name' => '§7Default',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'eclipse',
                'priority' => 1,
                'color' => '§3',
                'display_name' => 'Eclipse',
                'colored_name' => '§3Eclipse',
                'purchasable' => true,
                'price' => 150.0
            ],
            [
                'name' => 'phantom',
                'priority' => 2,
                'color' => '§5',
                'display_name' => 'Phantom',
                'colored_name' => '§5Phantom',
                'purchasable' => true,
                'price' => 300.0
            ],
            [
                'name' => 'netrunner',
                'priority' => 3,
                'color' => '§d',
                'display_name' => 'Netrunner',
                'colored_name' => '§dNetrunner',
                'purchasable' => true,
                'price' => 500.0
            ],
            [
                'name' => 'champ',
                'priority' => 4,
                'color' => '§g',
                'display_name' => 'Champ',
                'colored_name' => '§gChamp',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'media',
                'priority' => 5,
                'color' => '§b',
                'display_name' => 'Media',
                'colored_name' => '§bMedia',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'famous',
                'priority' => 6,
                'color' => '§6',
                'display_name' => 'Famous',
                'colored_name' => '§6Famous',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'tester',
                'priority' => 7,
                'color' => '§p',
                'display_name' => 'Tester',
                'colored_name' => '§pTester',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'moderator',
                'priority' => 100,
                'color' => '§a',
                'display_name' => 'Moderator',
                'colored_name' => '§aModerator',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'admin',
                'priority' => 150,
                'color' => '§u',
                'display_name' => 'Admin',
                'colored_name' => '§uAdmin',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'manager',
                'priority' => 200,
                'color' => '§c',
                'display_name' => 'Manager',
                'colored_name' => '§cManager',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'developer',
                'priority' => 500,
                'color' => '§m',
                'display_name' => 'Developer',
                'colored_name' => '§mDeveloper',
                'purchasable' => false,
                'price' => null
            ],
            [
                'name' => 'owner',
                'priority' => 1000,
                'color' => '§4',
                'display_name' => 'Owner',
                'colored_name' => '§4Owner',
                'purchasable' => false,
                'price' => null
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('ranks');
    }
};
