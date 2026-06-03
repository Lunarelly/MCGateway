<?php

namespace App\Http\Resources\Store\Rank\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class StoreRankCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => StoreRankResource::collection($this->collection)
        ];
    }
}
