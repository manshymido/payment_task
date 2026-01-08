<?php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use InvalidArgumentException;

class PaymentGatewayFactory
{
    /**
     * Create a payment gateway instance
     *
     * @param string $gatewayName
     * @return PaymentGatewayInterface
     * @throws InvalidArgumentException
     */
    public function create(string $gatewayName): PaymentGatewayInterface
    {
        $gateways = config('payment.gateways', []);

        if (!isset($gateways[$gatewayName])) {
            throw new InvalidArgumentException("Payment gateway '{$gatewayName}' is not configured.");
        }

        $gatewayConfig = $gateways[$gatewayName];

        if (!isset($gatewayConfig['enabled']) || !$gatewayConfig['enabled']) {
            throw new InvalidArgumentException("Payment gateway '{$gatewayName}' is not enabled.");
        }

        if (!isset($gatewayConfig['class'])) {
            throw new InvalidArgumentException("Payment gateway '{$gatewayName}' does not have a class configured.");
        }

        $gatewayClass = $gatewayConfig['class'];
        $config = $gatewayConfig['config'] ?? [];

        if (!class_exists($gatewayClass)) {
            throw new InvalidArgumentException("Payment gateway class '{$gatewayClass}' does not exist.");
        }

        if (!is_subclass_of($gatewayClass, PaymentGatewayInterface::class)) {
            throw new InvalidArgumentException("Payment gateway class '{$gatewayClass}' must implement PaymentGatewayInterface.");
        }

        return new $gatewayClass($config);
    }

    /**
     * Get all available gateways
     *
     * @return array
     */
    public function getAvailableGateways(): array
    {
        $gateways = config('payment.gateways', []);
        $available = [];

        foreach ($gateways as $name => $config) {
            if (isset($config['enabled']) && $config['enabled']) {
                $available[] = $name;
            }
        }

        return $available;
    }
}
