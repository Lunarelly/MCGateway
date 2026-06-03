<?php

namespace App\Http\Resources\Account\Statistics;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountPlayerStatisticsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'kills' => $this->resource->kills,
            'deaths' => $this->resource->deaths,
            'wins' => $this->resource->wins,
            'losses' => $this->resource->losses,
            'kill_streak' => $this->resource->kill_streak,
            'win_streak' => $this->resource->win_streak,
            'experience' => $this->resource->experience,
            'play_time' => $this->resource->play_time
        ];
    }
}
