<?php

namespace Tests\Unit;

use App\Services\PaymentGateways\CreditCardGateway;
use App\Services\PaymentGateways\PayPalGateway;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    public function test_credit_card_gateway_processes_payment(): void
    {
        $gateway = new CreditCardGateway();

        $result = $gateway->processPayment([
            'amount' => 100.00,
            'card_number' => '4111111111111111',
            'cvv' => '123',
        ]);

        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals('credit_card', $gateway->getName());
    }

    public function test_paypal_gateway_processes_payment(): void
    {
        $gateway = new PayPalGateway();

        $result = $gateway->processPayment([
            'amount' => 100.00,
            'email' => 'test@example.com',
        ]);

        $this->assertArrayHasKey('success', $result);
        $this->assertArrayHasKey('status', $result);
        $this->assertEquals('paypal', $gateway->getName());
    }

    public function test_payment_gateway_factory_creates_gateway(): void
    {
        $factory = new PaymentGatewayFactory();

        $gateway = $factory->create('credit_card');

        $this->assertInstanceOf(CreditCardGateway::class, $gateway);
    }

    public function test_payment_gateway_factory_throws_exception_for_invalid_gateway(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        $factory = new PaymentGatewayFactory();
        $factory->create('invalid_gateway');
    }
}
