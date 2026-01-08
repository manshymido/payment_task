<?php

namespace App\Services\PaymentGateways;

class PayPalGateway extends AbstractPaymentGateway
{
    public function processPayment(array $paymentData): array
    {
        $amount = $paymentData['amount'] ?? 0;
        $email = $paymentData['email'] ?? '';

        $success = $this->simulatePayment($amount, $email);

        if ($success) {
            $response = $this->buildSuccessResponse($this->generateTransactionId('PP'));
            $response['message'] = 'Payment processed successfully via PayPal';
            $response['gateway_response']['email'] = $email;

            return $response;
        }

        return $this->buildFailureResponse(
            'Invalid PayPal account or insufficient funds',
            ['message' => 'PayPal payment processing failed']
        );
    }

    public function refund(string $transactionId, float $amount): array
    {
        $response = $this->buildRefundResponse($transactionId, $amount, 'PP_REF');
        $response['message'] = 'PayPal refund processed successfully';

        return $response;
    }

    public function getName(): string
    {
        return 'paypal';
    }

    private function simulatePayment(float $amount, string $email): bool
    {
        // Simulate validation
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || $amount <= 0) {
            return false;
        }

        // Simulate success rate (85% success)
        return rand(1, 20) <= 17;
    }
}
