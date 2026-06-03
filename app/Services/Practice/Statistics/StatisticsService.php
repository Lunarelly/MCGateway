<?php

namespace App\Services\Practice\Statistics;

use App\Models\Practice\PracticeElo;
use App\Models\Practice\PracticeMode;
use App\Services\Practice\Statistics\Exceptions\StatisticsException;
use Illuminate\Support\Collection;

class StatisticsService implements StatisticsServiceInterface
{
    /** @throws StatisticsException */
    public function getEloLeaderboard(PracticeMode $mode): Collection
    {
        if (!$mode->ranked) {
            throw new StatisticsException('Provided mode is not played ranked');
        }

        return PracticeElo::query()
            ->where('mode_id', $mode->id)
            ->orderByDesc('amount')
            ->limit(10)
            ->get();
    }
}
