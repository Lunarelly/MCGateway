<?php

namespace App\Models\Practice\Match;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PracticeMatchReplay extends Model
{
    protected $fillable = [
        'match_id',
        'replay'
    ];

    public function match(): BelongsTo
    {
        return $this->belongsTo(PracticeMatch::class);
    }
}
