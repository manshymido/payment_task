<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This option controls the default payment gateway that will be used
    | when processing payments. You may change this to any gateway that
    | is configured in the "gateways" array below.
    |
    */

    'default_gateway' => env('DEFAULT_PAYMENT_GATEWAY', 'credit_card'),

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways
    |--------------------------------------------------------------------------
    |
    | Here you may configure all of the payment gateways for your application.
    | Each gateway should have a class, enabled status, and configuration.
    |
    */

    'gateways' => [
        'credit_card' => [
            'class' => \App\Services\PaymentGateways\CreditCardGateway::class,
            'enabled' => env('CC_GATEWAY_ENABLED', true),
            'config' => [
                'api_key' => env('CC_API_KEY'),
                'api_secret' => env('CC_API_SECRET'),
            ],
        ],

        'paypal' => [
            'class' => \App\Services\PaymentGateways\PayPalGateway::class,
            'enabled' => env('PAYPAL_GATEWAY_ENABLED', true),
            'config' => [
                'client_id' => env('PAYPAL_CLIENT_ID'),
                'client_secret' => env('PAYPAL_CLIENT_SECRET'),
            ],
        ],
    ],
];
