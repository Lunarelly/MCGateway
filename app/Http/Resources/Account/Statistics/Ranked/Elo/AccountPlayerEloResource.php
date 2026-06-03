<?php

namespace App\Http\Resources\Account\Statistics\Ranked\Elo;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AccountPlayerEloResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'mode_id' => $this->resource->mode->id,
            'mode_name' => $this->resource->mode->display_name,
            'amount' => $this->resource->amount
        ];
    }
}
