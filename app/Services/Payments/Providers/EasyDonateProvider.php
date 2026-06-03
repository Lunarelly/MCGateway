<?php

namespace App\Services\Payments\Providers;

use App\Models\Payment\Order;
use App\Services\Dto\Payments\Internal\MakeOrderDto;
use App\Services\Dto\Payments\Internal\PaymentProviderInfoDto;
use App\Services\Payments\Exceptions\PaymentException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

readonly class EasyDonateProvider implements PaymentProviderInterface
{
    private string $baseUrl;
    private string $serverId;
    private string $shopKey;
    private string $returnUrl;

    public function __construct()
    {
        $this->baseUrl = config('app.payment_provider.easydonate.base_url');
        $this->serverId = config('app.payment_provider.easydonate.server_id');
        $this->shopKey = config('app.payment_provider.easydonate.shop_key');
        $this->returnUrl = config('app.frontend.url') . config('app.frontend.payment_return_route');
    }

    protected function makeApiCall(string $url, array $params = [], string $method = 'get'): mixed
    {
        return Http::withHeaders([
            'Content-Type' => 'application/json',
            'Shop-Key' => $this->shopKey
        ])->$method($this->baseUrl . $url, $params)->json();
    }

    /** @throws PaymentException */
    public function createPayment(MakeOrderDto $dto): PaymentProviderInfoDto
    {
        $response = $this->makeApiCall('/shop/payment/create', [
            'customer' => $dto->player->nickname,
            'server_id' => $this->serverId,
            'products' => json_encode([
                (string)$dto->item->easyDonateData->product_id => $dto->amount
            ]),
            'email' => $dto->email,
            'success_url' => $this->returnUrl
        ]);

        if (!($response['success'] ?? false)) {
            Log::error('EasyDonate response is not successful', $response);
            throw new PaymentException('Provider response is not successful');
        }

        $paymentResponse = $response['response'];
        $paymentDetails = $paymentResponse['payment'];
        return new PaymentProviderInfoDto(
            (int)$paymentDetails['id'],
            $paymentResponse['url'],
            (float)$paymentDetails['cost']
        );
    }

    /** @throws PaymentException */
    public function verifyPayment(array $data): Order
    {
        $signature = $this->signature($data);
        if (strcasecmp($signature, $data['signature']) !== 0) {
            throw new PaymentException('Signature does not match');
        }

        $order = Order::where('provider_order_id', $data['payment_id'])->first();
        if ($order === null) {
            throw new PaymentException('Order not found (order_id=' . $data['payment_id'] . ')');
        }

        return $order;
    }

    protected function signature(array $data): string
    {
        $hashString = implode('@', [
            $data['payment_id'],
            $data['cost'],
            $data['customer']
        ]);
        return hash_hmac('sha256', $hashString, $this->shopKey);
    }
}
