<?php

namespace App\Http\Resources\Account\Statistics\Ranked;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountPlayerMatchResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'mode_id' => $this->resource->mode->id,
            'mode_name' => $this->resource->mode->display_name,
            'winner_id' => $this->resource->winner->id,
            'winner_nickname' => $this->resource->winner->nickname,
            'loser_id' => $this->resource->loser->id,
            'loser_nickname' => $this->resource->loser->nickname,
            'ranked' => $this->resource->ranked,
            'winner_elo' => $this->resource->winner_elo,
            'loser_elo' => $this->resource->loser_elo,
            'created_at' => $this->resource->created_at
        ];
    }
}
