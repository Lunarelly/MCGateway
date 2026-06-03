<?php

namespace App\Http\Resources\Account\Statistics;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AccountPlayerStatisticsCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => AccountPlayerStatisticsResource::collection($this->collection)
        ];
    }
}
