<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Http\Requests\Payments\MakeOrderRequest;
use App\Http\Resources\Payment\Provider\PaymentProviderCollection;
use App\Models\Payment\PaymentProvider;
use App\Services\Dto\Payments\Internal\MakeOrderDto;
use App\Services\Payments\Exceptions\PaymentException;
use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentGatewayInterface $paymentGateway)
    {
    }

    public function allProviders(): PaymentProviderCollection
    {
        return new PaymentProviderCollection(PaymentProvider::active()->get());
    }

    /** @throws PaymentException */
    public function makeOrder(MakeOrderRequest $request): JsonResponse
    {
        $result = $this->paymentGateway->makeOrder(MakeOrderDto::fromRequest($request));
        return $this->success($result->jsonSerialize());
    }
}
