<?php

namespace App\Enums\Store\Payment;

use App\Models\Payment\PaymentProvider;

enum PaymentProviderEnum: int
{
    case EasyDonate = 1;

    public function model(): PaymentProvider
    {
        return PaymentProvider::findOrFail($this->value);
    }
}
