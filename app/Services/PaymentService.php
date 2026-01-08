<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Exceptions\PaymentException;
use App\Models\Order;
use App\Models\Payment;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private PaymentRepositoryInterface $paymentRepository,
        private OrderRepositoryInterface $orderRepository,
        private PaymentGatewayFactory $gatewayFactory
    ) {
    }

    public function processPayment(array $data): Payment
    {
        $order = $this->orderRepository->findById($data['order_id']);

        if (!$order) {
            throw new PaymentException('Order not found.');
        }

        if (!$order->canProcessPayment()) {
            throw new PaymentException('Payments can only be processed for orders in confirmed status.');
        }

        $gatewayName = $data['gateway'] ?? config('payment.default_gateway');
        $gateway = $this->gatewayFactory->create($gatewayName);

        // Prepare payment data for gateway
        $paymentData = $this->prepareGatewayData($gatewayName, $order, $data);

        // Process payment through gateway
        $result = $gateway->processPayment($paymentData);

        // Create payment record
        $payment = $this->paymentRepository->create([
            'payment_id' => Str::uuid()->toString(),
            'order_id' => $order->id,
            'status' => $result['status'] === 'successful' ? 'successful' : 'failed',
            'payment_method' => $data['payment_method'] ?? $gatewayName,
            'gateway' => $gatewayName,
            'amount' => $order->total,
            'gateway_response' => $result['gateway_response'] ?? [],
        ]);

        if (!$result['success']) {
            throw new PaymentException($result['message'] ?? 'Payment processing failed.');
        }

        return $payment->load('order');
    }

    public function getPayment(int $id): ?Payment
    {
        return $this->paymentRepository->findById($id);
    }

    public function getPayments(?int $orderId = null, int $perPage = 15)
    {
        if ($orderId) {
            return $this->paymentRepository->findByOrder($orderId);
        }

        return $this->paymentRepository->paginate($perPage);
    }

    private function prepareGatewayData(string $gatewayName, Order $order, array $data): array
    {
        $paymentData = [
            'amount' => $order->total,
            'order_id' => $order->id,
        ];

        $gatewaySpecificFields = [
            'credit_card' => ['card_number', 'cvv'],
            'paypal' => ['email'],
        ];

        if (isset($gatewaySpecificFields[$gatewayName])) {
            foreach ($gatewaySpecificFields[$gatewayName] as $field) {
                $paymentData[$field] = $data[$field] ?? '';
            }
        }

        return $paymentData;
    }
}
