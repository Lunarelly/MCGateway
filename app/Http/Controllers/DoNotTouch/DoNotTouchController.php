<?php

namespace App\Http\Controllers\DoNotTouch;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class DoNotTouchController extends Controller
{
    public function eclipse(): JsonResponse
    {
        return $this->error('Gone', Response::HTTP_GONE);
    }
}
