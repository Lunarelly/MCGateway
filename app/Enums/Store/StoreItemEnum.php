<?php

namespace App\Enums\Store;

use App\Models\Store\StoreItem;

enum StoreItemEnum: int
{
    case Unban = 1;
    case Unmute = 2;

    public function model(): StoreItem
    {
        return StoreItem::findOrFail($this->value);
    }
}
