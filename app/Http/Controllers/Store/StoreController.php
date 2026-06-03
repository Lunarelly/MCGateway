<?php

namespace App\Http\Controllers\Store;

use App\Enums\Store\StoreItemEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\Store\Rank\Public\StoreRankCollection;
use App\Http\Resources\Store\Item\StoreItemCollection;
use App\Models\Player\Player;
use App\Models\Player\Rank;
use App\Models\Store\StoreItem;
use Illuminate\Http\JsonResponse;

class StoreController extends Controller
{
    public function verifyPlayerNickname(string $nickname): JsonResponse
    {
        $player = Player::where('nickname', $nickname)->first();
        if ($player === null) {
            return $this->error('Player not found');
        }

        return $this->success();
    }

    public function allRanks(): StoreRankCollection
    {
        return new StoreRankCollection(Rank::purchasable()->get());
    }

    public function allRanksForPlayer(string $nickname): StoreRankCollection
    {
        $player = Player::where('nickname', $nickname)->firstOrFail();
        $ranks = Rank::purchasable()
            ->where('priority', '>', $player->getRank()->priority)
            ->get();
        return new StoreRankCollection($ranks);
    }

    public function allStoreItems(): StoreItemCollection
    {
        return new StoreItemCollection(StoreItem::all());
    }

    public function allStoreItemsForPlayer(string $nickname): StoreItemCollection
    {
        $player = Player::where('nickname', $nickname)->firstOrFail();
        $storeItems = StoreItem::all()->filter(function (StoreItem $storeItem) use ($player): bool {
            return match ($storeItem->getEnum()) {
                StoreItemEnum::Unban => $player->activeBan() !== null,
                StoreItemEnum::Unmute => $player->activeMute() !== null,
                default => true
            };
        });
        return new StoreItemCollection($storeItems);
    }
}
