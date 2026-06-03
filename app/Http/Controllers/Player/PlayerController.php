<?php

namespace App\Http\Controllers\Player;

use App\Http\Controllers\Controller;
use App\Http\Resources\Player\PlayerCollection;
use App\Http\Resources\Player\PlayerResource;
use App\Models\Player\Player;
use Symfony\Component\HttpFoundation\JsonResponse;

class PlayerController extends Controller
{
    public function show(Player $player): PlayerResource
    {
        return new PlayerResource($player);
    }

    public function search(string $nickname): PlayerCollection|JsonResponse
    {
        if (strlen($nickname) < 2) {
            return $this->error('Nickname must be at least 2 characters long');
        }

        $players = Player::query()
            ->where('nickname', 'like', '%' . $nickname . '%')
            ->limit(10)
            ->get();

        return new PlayerCollection($players);
    }
}
