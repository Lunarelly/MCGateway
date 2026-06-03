<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

abstract class Controller
{
    protected function success(array $data = [], int $code = SymfonyResponse::HTTP_OK): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $data
        ], $code);
    }

    protected function error(string $message, int $code = SymfonyResponse::HTTP_BAD_REQUEST): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], $code);
    }

    protected function image(mixed $image, bool $private = true, int $maxAge = 3600, string $format = 'png'): Response
    {
        return response($image, SymfonyResponse::HTTP_OK)
            ->header('Content-Type', 'image/' . $format)
            ->header('Content-Length', (string)strlen($image))
            ->header('Cache-Control', ($private ? 'private' : 'public') . ', max-age=' . $maxAge);
    }
}
