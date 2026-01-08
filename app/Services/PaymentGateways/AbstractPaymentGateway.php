<?php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;

abstract class AbstractPaymentGateway implements PaymentGatewayInterface
{
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    protected function buildSuccessResponse(string $transactionId, array $additionalData = []): array
    {
        return array_merge([
            'success' => true,
            'transaction_id' => $transactionId,
            'status' => 'successful',
            'message' => 'Payment processed successfully',
            'gateway_response' => [
                'gateway' => $this->getName(),
                'processed_at' => now()->toIso8601String(),
            ],
        ], $additionalData);
    }

    protected function buildFailureResponse(string $errorMessage, array $additionalData = []): array
    {
        return array_merge([
            'success' => false,
            'transaction_id' => null,
            'status' => 'failed',
            'message' => 'Payment processing failed',
            'gateway_response' => [
                'gateway' => $this->getName(),
                'error' => $errorMessage,
            ],
        ], $additionalData);
    }

    protected function generateTransactionId(string $prefix): string
    {
        return $prefix . '_' . uniqid();
    }

    protected function buildRefundResponse(string $transactionId, float $amount, string $refundPrefix = 'REF'): array
    {
        return [
            'success' => true,
            'refund_id' => $this->generateTransactionId($refundPrefix),
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'message' => 'Refund processed successfully',
        ];
    }
}
