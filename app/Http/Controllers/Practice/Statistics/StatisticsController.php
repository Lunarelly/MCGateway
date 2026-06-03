<?php

namespace App\Http\Controllers\Practice\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Resources\Practice\Statistics\Elo\PracticePlayerEloCollection;
use App\Models\Player\Player;
use App\Models\Practice\PracticeElo;

class StatisticsController extends Controller
{
    public function elo(Player $player): PracticePlayerEloCollection
    {
        $elo = PracticeElo::where('player_id', $player->id)
            ->with(['mode'])
            ->get();
        return new PracticePlayerEloCollection($elo);
    }
}
