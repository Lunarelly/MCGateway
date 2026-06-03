<?php

namespace App\Enums\Rank;

use App\Models\Player\Rank;

enum RankEnum: int
{
    case Default = 1;
    case Eclipse = 2;
    case Phantom = 3;
    case Netrunner = 4;
    case Champ = 5;
    case Media = 6;
    case Famous = 7;
    case Tester = 8;
    case Moderator = 9;
    case Admin = 10;
    case Manager = 11;
    case Developer = 12;
    case Owner = 13;

    public function model(): Rank
    {
        return Rank::findOrFail($this->value);
    }
}
