<?php

namespace App\Services\PaymentGateways;

class CreditCardGateway extends AbstractPaymentGateway
{
    public function processPayment(array $paymentData): array
    {
        $amount = $paymentData['amount'] ?? 0;
        $cardNumber = $paymentData['card_number'] ?? '';
        $cvv = $paymentData['cvv'] ?? '';

        $success = $this->simulatePayment($amount, $cardNumber, $cvv);

        if ($success) {
            return $this->buildSuccessResponse($this->generateTransactionId('CC'));
        }

        return $this->buildFailureResponse('Invalid card details or insufficient funds');
    }

    public function refund(string $transactionId, float $amount): array
    {
        return $this->buildRefundResponse($transactionId, $amount);
    }

    public function getName(): string
    {
        return 'credit_card';
    }

    private function simulatePayment(float $amount, string $cardNumber, string $cvv): bool
    {
        // Simulate validation
        if (empty($cardNumber) || empty($cvv) || $amount <= 0) {
            return false;
        }

        // Simulate success rate (90% success)
        return rand(1, 10) <= 9;
    }
}
