# Laravel Order and Payment Management API

A comprehensive Laravel-based API for managing orders and payments with extensible payment gateway support using the Strategy Pattern.

## Features

- **Order Management**: Create, update, delete, and view orders with status filtering
- **Payment Processing**: Process payments through multiple gateways (Credit Card, PayPal)
- **Authentication**: JWT-based authentication using Laravel Sanctum
- **Extensible Architecture**: Easy to add new payment gateways using Strategy Pattern
- **RESTful API**: Follows REST principles with proper HTTP methods and status codes
- **Comprehensive Testing**: Feature and unit tests included
- **Clean Code**: Follows PSR-12 standards and SOLID principles

## Requirements

- PHP >= 8.2
- Composer
- MySQL/PostgreSQL/SQLite
- Laravel 12.x

## Installation

1. Clone the repository:
```bash
git clone <repository-url>
cd task
```

2. Install dependencies:
```bash
composer install
```

3. Copy environment file:
```bash
cp .env.example .env
```

4. Generate application key:
```bash
php artisan key:generate
```

5. Configure database in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

6. Run migrations:
```bash
php artisan migrate
```

7. (Optional) Publish Sanctum config:
```bash
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
```

## Configuration

### Payment Gateway Configuration

Payment gateways are configured in `config/payment.php`. You can add environment variables in `.env`:

```env
DEFAULT_PAYMENT_GATEWAY=credit_card

# Credit Card Gateway
CC_GATEWAY_ENABLED=true
CC_API_KEY=your_api_key
CC_API_SECRET=your_api_secret

# PayPal Gateway
PAYPAL_GATEWAY_ENABLED=true
PAYPAL_CLIENT_ID=your_client_id
PAYPAL_CLIENT_SECRET=your_client_secret
```

## API Endpoints

### Authentication

- `POST /api/auth/register` - Register a new user
- `POST /api/auth/login` - Login user
- `POST /api/auth/logout` - Logout user (requires authentication)

### Orders

- `GET /api/orders` - List all orders (with pagination and status filter)
- `GET /api/orders/{id}` - Get order details
- `POST /api/orders` - Create a new order
- `PUT /api/orders/{id}` - Update an order
- `DELETE /api/orders/{id}` - Delete an order
- `GET /api/orders/{id}/payments` - Get payments for an order

### Payments

- `GET /api/payments` - List all payments (with pagination)
- `GET /api/payments?order_id={id}` - Get payments for a specific order
- `GET /api/payments/{id}` - Get payment details
- `POST /api/payments` - Process a payment

## Usage Examples

### Register User

```bash
POST /api/auth/register
Content-Type: application/json

{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Create Order

```bash
POST /api/orders
Authorization: Bearer {token}
Content-Type: application/json

{
    "user_id": 1,
    "items": [
        {
            "product_name": "Product 1",
            "quantity": 2,
            "price": 100.00
        },
        {
            "product_name": "Product 2",
            "quantity": 1,
            "price": 50.00
        }
    ]
}
```

### Process Payment (Credit Card)

```bash
POST /api/payments
Authorization: Bearer {token}
Content-Type: application/json

{
    "order_id": 1,
    "payment_method": "credit_card",
    "gateway": "credit_card",
    "card_number": "4111111111111111",
    "cvv": "123"
}
```

### Process Payment (PayPal)

```bash
POST /api/payments
Authorization: Bearer {token}
Content-Type: application/json

{
    "order_id": 1,
    "payment_method": "paypal",
    "gateway": "paypal",
    "email": "user@example.com"
}
```

## Business Rules

1. **Payment Processing**: Payments can only be processed for orders with status "confirmed"
2. **Order Deletion**: Orders cannot be deleted if they have associated payments
3. **Total Calculation**: Order total is automatically calculated from items

## Adding a New Payment Gateway

The system uses the Strategy Pattern to allow easy addition of new payment gateways. Here's how to add a new gateway:

### Step 1: Create Gateway Class

Create a new class in `app/Services/PaymentGateways/` that implements `PaymentGatewayInterface`:

```php
<?php

namespace App\Services\PaymentGateways;

use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;

class StripeGateway implements PaymentGatewayInterface
{
    private array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config;
    }

    public function processPayment(array $paymentData): array
    {
        // Implement payment processing logic
        return [
            'success' => true,
            'transaction_id' => 'STRIPE_' . uniqid(),
            'status' => 'successful',
            'message' => 'Payment processed successfully',
            'gateway_response' => [],
        ];
    }

    public function refund(string $transactionId, float $amount): array
    {
        // Implement refund logic
        return [
            'success' => true,
            'refund_id' => 'STRIPE_REF_' . uniqid(),
            'transaction_id' => $transactionId,
            'amount' => $amount,
            'message' => 'Refund processed successfully',
        ];
    }

    public function getName(): string
    {
        return 'stripe';
    }
}
```

### Step 2: Add Configuration

Add the gateway configuration to `config/payment.php`:

```php
'gateways' => [
    // ... existing gateways
    'stripe' => [
        'class' => \App\Services\PaymentGateways\StripeGateway::class,
        'enabled' => env('STRIPE_GATEWAY_ENABLED', true),
        'config' => [
            'api_key' => env('STRIPE_API_KEY'),
            'api_secret' => env('STRIPE_API_SECRET'),
        ],
    ],
],
```

### Step 3: Add Environment Variables

Add the necessary environment variables to `.env`:

```env
STRIPE_GATEWAY_ENABLED=true
STRIPE_API_KEY=your_stripe_api_key
STRIPE_API_SECRET=your_stripe_api_secret
```

### Step 4: Update Validation (Optional)

If your gateway requires specific validation rules, update `app/Http/Requests/Payment/ProcessPaymentRequest.php`:

```php
if ($gateway === 'stripe') {
    $rules['stripe_token'] = 'required|string';
}
```

That's it! The new gateway is now available and can be used without modifying any existing code.

## Testing

Run the test suite:

```bash
php artisan test
```

Run specific test groups:

```bash
# Feature tests
php artisan test --testsuite=Feature

# Unit tests
php artisan test --testsuite=Unit
```

## API Documentation

A Postman collection is included in the repository (`postman_collection.json`). Import it into Postman to test all endpoints.

## Code Quality

The project follows:
- **PSR-12** coding standards
- **SOLID** principles
- **DRY** (Don't Repeat Yourself) principle
- **Repository Pattern** for data access
- **Service Layer** for business logic
- **Strategy Pattern** for payment gateways

## Project Structure

```
app/
├── Exceptions/          # Custom exceptions
├── Http/
│   ├── Controllers/     # API controllers
│   ├── Requests/       # Form request validation
│   └── Resources/      # API resource transformers
├── Models/             # Eloquent models
├── Repositories/       # Repository pattern implementation
├── Services/           # Business logic services
│   └── PaymentGateways/ # Payment gateway implementations
└── Providers/         # Service providers

config/
└── payment.php         # Payment gateway configuration

routes/
└── api.php            # API routes

tests/
├── Feature/           # Feature tests
└── Unit/              # Unit tests
```

## License

This project is open-sourced software licensed under the MIT license.

## Support

For issues and questions, please open an issue on the repository.
