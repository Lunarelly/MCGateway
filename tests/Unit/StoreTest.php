<?php

namespace Tests\Unit;

use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class StoreTest extends TestCase
{
    public function test_payment_providers(): void
    {
        $response = $this->get('/api/payments/providers');
        $this->assertTrue($response->getStatusCode() === Response::HTTP_OK);
    }
}
