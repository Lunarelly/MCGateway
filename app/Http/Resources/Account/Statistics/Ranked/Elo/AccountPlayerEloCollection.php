<?php

namespace App\Http\Resources\Account\Statistics\Ranked\Elo;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AccountPlayerEloCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => AccountPlayerEloResource::collection($this->collection)
        ];
    }
}
