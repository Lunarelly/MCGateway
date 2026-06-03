<?php

namespace App\Http\Resources\Player;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PlayerCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => PlayerResource::collection($this->collection)
        ];
    }
}
