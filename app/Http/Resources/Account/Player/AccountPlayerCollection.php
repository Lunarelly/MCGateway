<?php

namespace App\Http\Resources\Account\Player;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AccountPlayerCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => AccountPlayerResource::collection($this->collection)
        ];
    }
}
