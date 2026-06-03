<?php

use App\Enums\Rank\RankEnum;
use App\Enums\Store\StoreItemEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('easy_donate_data', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('product_id')->unique();
            $table->foreignId('rank_id')->nullable()->unique()->constrained('ranks')->cascadeOnDelete();
            $table->foreignId('store_item_id')->nullable()->unique()->constrained('store_items')->cascadeOnDelete();
        });

        DB::table('easy_donate_data')->insert([
            [
                'product_id' => 1075786,
                'rank_id' => RankEnum::Eclipse->value,
                'store_item_id' => null
            ],
            [
                'product_id' => 1075787,
                'rank_id' => RankEnum::Phantom->value,
                'store_item_id' => null
            ],
            [
                'product_id' => 1075788,
                'rank_id' => RankEnum::Netrunner->value,
                'store_item_id' => null
            ],
            [
                'product_id' => 1075789,
                'rank_id' => null,
                'store_item_id' => StoreItemEnum::Unban->value
            ],
            [
                'product_id' => 1075790,
                'rank_id' => null,
                'store_item_id' => StoreItemEnum::Unmute->value
            ]
        ]);

        DB::table('payment_providers')->insert([
            [
                'name' => 'easydonate',
                'display_name' => 'EasyDonate',
                'active' => false
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('easydonate_data');
    }
};
