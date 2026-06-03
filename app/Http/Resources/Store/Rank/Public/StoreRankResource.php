<?php

namespace App\Http\Resources\Store\Rank\Public;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreRankResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'name' => $this->resource->name,
            'display_name' => $this->resource->display_name,
            'purchasable' => $this->resource->purchasable,
            'price' => $this->resource->price
        ];
    }
}
