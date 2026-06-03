<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{
    public function index(): UserResource|JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->error('Not authenticated', Response::HTTP_UNAUTHORIZED);
        }
        return new UserResource($user);
    }

    public function logout(): JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->error('Unauthorized');
        }

        $user->currentAccessToken()?->delete();
        return $this->success([
            'message' => 'Logged out'
        ]);
    }

    public function logoutAll(): JsonResponse
    {
        $user = Auth::user();
        if ($user === null) {
            return $this->error('Unauthorized');
        }

        $user->tokens()->delete();
        return $this->success([
            'message' => 'Logged out on all devices'
        ]);
    }
}
