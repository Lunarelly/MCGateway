<?php

namespace App\Http\Resources\Store\Item;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class StoreItemCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => StoreItemResource::collection($this->collection)
        ];
    }
}
