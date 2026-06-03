<?php

namespace App\Http\Resources\Account\Statistics\Ranked;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class AccountPlayerMatchCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => AccountPlayerMatchResource::collection($this->collection)
        ];
    }
}
