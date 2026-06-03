<?php

namespace App\Http\Controllers\Account;

use App\Enums\Rank\RankEnum;
use App\Http\Controllers\Controller;
use App\Http\Resources\Account\Player\AccountPlayerResource;
use App\Http\Resources\Account\Rank\AccountRankResource;
use App\Http\Resources\Account\Statistics\AccountPlayerStatisticsResource;
use App\Http\Resources\Account\Statistics\Ranked\AccountPlayerMatchResource;
use App\Http\Resources\Account\Statistics\Ranked\Elo\AccountPlayerEloCollection;
use App\Models\Player\Player;
use App\Models\Practice\Match\PracticeMatch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Response as HttpResponse;

class AccountController extends Controller
{
    protected function getPlayer(): ?Player
    {
        return Auth::user()?->player;
    }

    public function player(): AccountPlayerResource|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        return new AccountPlayerResource($player);
    }

    public function rank(): AccountRankResource|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        return new AccountRankResource($player->rank ?? RankEnum::Default->model());
    }

    public function elo(): AccountPlayerEloCollection|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        return new AccountPlayerEloCollection($player->elos()->with('mode')->get());
    }

    public function statistics(): AccountPlayerStatisticsResource|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        return new AccountPlayerStatisticsResource($player->statistics);
    }

    public function matches(Request $request): AnonymousResourceCollection|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        $perPage = max(1, min($request->integer('per_page', 20), 100));
        $matches = PracticeMatch::query()
            ->with(['mode', 'winner', 'loser'])
            ->where(function (Builder $query) use ($player): void {
                $query
                    ->where('winner_id', $player->id)
                    ->orWhere('loser_id', $player->id);
            })
            ->when($request->boolean('only_ranked'), function (Builder $query): void {
                $query->where('ranked', true);
            })
            ->latest()
            ->paginate($perPage)
            ->appends($request->query());

        return AccountPlayerMatchResource::collection($matches);
    }

    public function head(): HttpResponse|JsonResponse
    {
        $player = $this->getPlayer();
        if ($player === null) {
            return $this->error('Player not found', Response::HTTP_NOT_FOUND);
        }

        $head = $player->head;
        if ($head === null) {
            return $this->error('Player head not found', Response::HTTP_NOT_FOUND);
        }

        $imageData = $head->head_image;
        if (!str_starts_with($imageData, "\x89PNG")) {
            return $this->error('Invalid player head image', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return $this->image($imageData);
    }
}
