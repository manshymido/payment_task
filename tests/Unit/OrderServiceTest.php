<?php

namespace Tests\Unit;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Mockery;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_total(): void
    {
        $service = new OrderService(
            Mockery::mock(OrderRepositoryInterface::class)
        );

        $items = [
            ['quantity' => 2, 'price' => 100.00],
            ['quantity' => 1, 'price' => 50.00],
        ];

        $total = $service->calculateTotal($items);

        $this->assertEquals(250.00, $total);
    }

    public function test_order_can_be_deleted_when_no_payments(): void
    {
        $order = Order::factory()->create();

        $this->assertTrue($order->canBeDeleted());
    }

    public function test_order_cannot_be_deleted_when_has_payments(): void
    {
        $order = Order::factory()->create();
        $order->payments()->create([
            'payment_id' => 'test-payment',
            'status' => 'successful',
            'payment_method' => 'credit_card',
            'gateway' => 'credit_card',
            'amount' => 100.00,
        ]);

        $this->assertFalse($order->canBeDeleted());
    }

    public function test_order_can_process_payment_when_confirmed(): void
    {
        $order = Order::factory()->create(['status' => 'confirmed']);

        $this->assertTrue($order->canProcessPayment());
    }

    public function test_order_cannot_process_payment_when_pending(): void
    {
        $order = Order::factory()->create(['status' => 'pending']);

        $this->assertFalse($order->canProcessPayment());
    }
}
