<?php

namespace App\Http\Resources\Practice\Statistics\Leaderboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PracticeEloLeaderboardEntryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => PracticeEloLeaderboardEntryResource::collection($this->collection)
        ];
    }
}
