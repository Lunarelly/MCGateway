<?php

use App\Enums\Practice\Cosmetics\PracticeTagRarityEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('practice_tags', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('display_name');
            $table->string('colored_name');
            $table->foreignId('rarity_id')->constrained('practice_tag_rarities')->cascadeOnDelete();
        });

        DB::table('practice_tags')->insert([
            [
                'name' => 'test',
                'display_name' => 'Test',
                'colored_name' => '§l§6Test§r',
                'rarity_id' => PracticeTagRarityEnum::Uncommon->value
            ],
            // and so on...
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_tags');
    }
};
