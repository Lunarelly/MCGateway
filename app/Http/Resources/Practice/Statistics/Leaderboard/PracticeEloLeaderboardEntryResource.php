<?php

namespace App\Http\Resources\Practice\Statistics\Leaderboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PracticeEloLeaderboardEntryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->player->id,
            'nickname' => $this->resource->player->nickname,
            'amount' => $this->resource->amount
        ];
    }
}
