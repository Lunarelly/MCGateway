<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Models\Payment\PaymentProvider;
use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(private readonly PaymentGatewayInterface $paymentGateway)
    {
    }

    public function process(PaymentProvider $provider, Request $request): JsonResponse
    {
        $this->paymentGateway->processOrderCallback($provider, $request->input());
        return $this->success();
    }
}
