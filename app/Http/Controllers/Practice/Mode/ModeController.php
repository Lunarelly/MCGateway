<?php

namespace App\Http\Controllers\Practice\Mode;

use App\Http\Controllers\Controller;
use App\Http\Resources\Practice\Mode\PracticeModeCollection;
use App\Models\Practice\PracticeMode;

class ModeController extends Controller
{
    public function all(): PracticeModeCollection
    {
        return new PracticeModeCollection(PracticeMode::all());
    }

    public function allRanked(): PracticeModeCollection
    {
        return new PracticeModeCollection(PracticeMode::ranked()->get());
    }
}
