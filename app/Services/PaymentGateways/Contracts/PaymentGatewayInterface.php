<?php

namespace App\Services\PaymentGateways\Contracts;

interface PaymentGatewayInterface
{
    /**
     * Process a payment
     *
     * @param array $paymentData
     * @return array
     */
    public function processPayment(array $paymentData): array;

    /**
     * Process a refund
     *
     * @param string $transactionId
     * @param float $amount
     * @return array
     */
    public function refund(string $transactionId, float $amount): array;

    /**
     * Get the gateway name
     *
     * @return string
     */
    public function getName(): string;
}
