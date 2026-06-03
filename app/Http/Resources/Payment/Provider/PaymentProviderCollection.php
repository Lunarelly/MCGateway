<?php

namespace App\Http\Resources\Payment\Provider;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class PaymentProviderCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => PaymentProviderResource::collection($this->collection)
        ];
    }
}
