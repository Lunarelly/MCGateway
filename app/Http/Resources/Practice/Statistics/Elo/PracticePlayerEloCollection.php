<?php

namespace App\Http\Resources\Practice\Statistics\Elo;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PracticePlayerEloCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => PracticePlayerEloResource::collection($this->collection)
        ];
    }
}
