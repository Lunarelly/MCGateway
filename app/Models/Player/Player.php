<?php

namespace App\Models\Player;

use App\Enums\Rank\RankEnum;
use App\Models\Payment\Order;
use App\Models\Player\Records\PlayerDeviceIdRecord;
use App\Models\Player\Records\PlayerIpRecord;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedCape;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedFog;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedKillEffect;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedKillMessage;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedPotionColor;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedTag;
use App\Models\Practice\Cosmetics\Owned\PracticeOwnedTrophy;
use App\Models\Practice\Cosmetics\PracticeCosmetic;
use App\Models\Practice\Match\PracticeMatch;
use App\Models\Practice\PracticeElo;
use App\Models\Practice\PracticeKit;
use App\Models\Practice\PracticeSetting;
use App\Models\Practice\PracticeStatistic;
use App\Models\Practice\Quest\PracticePlayerQuest;
use App\Models\Punishments\Ban;
use App\Models\Punishments\Mute;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Player extends Model
{
    protected $fillable = [
        'xuid',
        'nickname',
        'ip',
        'device_id',
        'input_mode',
        'device_os',
        'game_version',
        'rank_id'
    ];

    protected function casts(): array
    {
        return [
            'input_mode' => 'integer',
            'device_os' => 'integer'
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(PracticeSetting::class);
    }

    public function statistics(): HasOne
    {
        return $this->hasOne(PracticeStatistic::class);
    }

    public function cosmetics(): HasOne
    {
        return $this->hasOne(PracticeCosmetic::class);
    }

    public function kits(): HasMany
    {
        return $this->hasMany(PracticeKit::class);
    }

    public function elos(): HasMany
    {
        return $this->hasMany(PracticeElo::class);
    }

    public function bans(): HasMany
    {
        return $this->hasMany(Ban::class);
    }

    public function mutes(): HasMany
    {
        return $this->hasMany(Mute::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function ownedCapes(): HasMany
    {
        return $this->hasMany(PracticeOwnedCape::class);
    }

    public function ownedTags(): HasMany
    {
        return $this->hasMany(PracticeOwnedTag::class);
    }

    public function ownedPotionColors(): HasMany
    {
        return $this->hasMany(PracticeOwnedPotionColor::class);
    }

    public function ownedKillEffects(): HasMany
    {
        return $this->hasMany(PracticeOwnedKillEffect::class);
    }

    public function ownedKillMessages(): HasMany
    {
        return $this->hasMany(PracticeOwnedKillMessage::class);
    }

    public function ownedTrophies(): HasMany
    {
        return $this->hasMany(PracticeOwnedTrophy::class);
    }

    public function ownedFogs(): HasMany
    {
        return $this->hasMany(PracticeOwnedFog::class);
    }

    public function executedBans(): HasMany
    {
        return $this->hasMany(Ban::class, 'executor_id');
    }

    public function executedMutes(): HasMany
    {
        return $this->hasMany(Mute::class, 'executor_id');
    }

    public function wonMatches(): HasMany
    {
        return $this->hasMany(PracticeMatch::class, 'winner_id');
    }

    public function lostMatches(): HasMany
    {
        return $this->hasMany(PracticeMatch::class, 'loser_id');
    }

    public function head(): HasOne
    {
        return $this->hasOne(PlayerHead::class);
    }

    public function deviceIdRecords(): HasMany
    {
        return $this->hasMany(PlayerDeviceIdRecord::class);
    }

    public function ipRecords(): HasMany
    {
        return $this->hasMany(PlayerIpRecord::class);
    }

    public function quests(): HasMany
    {
        return $this->hasMany(PracticePlayerQuest::class);
    }

    public function getRank(): Rank
    {
        return $this->rank === null ? RankEnum::Default->model() : $this->rank;
    }

    public function activeBan(): ?Ban
    {
        return $this->bans()
            ->where('active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();
    }

    public function activeMute(): ?Mute
    {
        return $this->mutes()
            ->where('active', true)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();
    }
}
