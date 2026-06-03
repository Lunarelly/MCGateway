<?php

namespace App\Services\Practice\Statistics;

use App\Models\Practice\PracticeMode;
use Illuminate\Support\Collection;

interface StatisticsServiceInterface
{
    public function getEloLeaderboard(PracticeMode $mode): Collection;
}
