<?php

namespace App\Enums\Practice\Mode;

use App\Models\Practice\PracticeMode;

enum PracticeModeEnum: int
{
    case NoDebuffModern = 1;
    case NoDebuffLow = 2;
    case NoDebuffHigh = 3;
    case GApple = 4;
    case MidFight = 5;

    public function getModel(): PracticeMode
    {
        return PracticeMode::findOrFail($this->value);
    }
}
