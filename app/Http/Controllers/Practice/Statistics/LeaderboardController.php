<?php

namespace App\Http\Controllers\Practice\Statistics;

use App\Http\Controllers\Controller;
use App\Http\Resources\Practice\Statistics\Leaderboard\PracticeEloLeaderboardEntryCollection;
use App\Models\Practice\PracticeMode;
use App\Services\Practice\Statistics\StatisticsServiceInterface;

class LeaderboardController extends Controller
{
    public function __construct(private readonly StatisticsServiceInterface $service)
    {
    }

    public function elo(PracticeMode $mode): PracticeEloLeaderboardEntryCollection
    {
        $leaderboard = $this->service->getEloLeaderboard($mode);
        return new PracticeEloLeaderboardEntryCollection($leaderboard);
    }
}
