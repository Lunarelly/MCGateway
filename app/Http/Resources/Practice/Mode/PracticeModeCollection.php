<?php

namespace App\Http\Resources\Practice\Mode;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PracticeModeCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => PracticeModeResource::collection($this->collection)
        ];
    }
}
