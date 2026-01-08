<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentProcessingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private string $token;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
    }

    public function test_can_process_payment_for_confirmed_order(): void
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'confirmed',
            'total' => 100.00,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_method' => 'credit_card',
                'gateway' => 'credit_card',
                'card_number' => '4111111111111111',
                'cvv' => '123',
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'payment_id',
                    'order_id',
                    'status',
                    'payment_method',
                    'gateway',
                    'amount',
                ],
            ]);

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'gateway' => 'credit_card',
        ]);
    }

    public function test_cannot_process_payment_for_pending_order(): void
    {
        $order = Order::factory()->create([
            'user_id' => $this->user->id,
            'status' => 'pending',
            'total' => 100.00,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_method' => 'credit_card',
                'gateway' => 'credit_card',
                'card_number' => '4111111111111111',
                'cvv' => '123',
            ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Payments can only be processed for orders in confirmed status.',
            ]);
    }

    public function test_can_view_payments(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'confirmed']);
        $order->payments()->create([
            'payment_id' => 'test-payment-1',
            'status' => 'successful',
            'payment_method' => 'credit_card',
            'gateway' => 'credit_card',
            'amount' => 100.00,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/payments');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'payment_id', 'order_id', 'status'],
                ],
            ]);
    }

    public function test_can_view_payments_by_order(): void
    {
        $order = Order::factory()->create(['user_id' => $this->user->id, 'status' => 'confirmed']);
        $order->payments()->create([
            'payment_id' => 'test-payment-1',
            'status' => 'successful',
            'payment_method' => 'credit_card',
            'gateway' => 'credit_card',
            'amount' => 100.00,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson("/api/orders/{$order->id}/payments");

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data' => [
                    '*' => ['id', 'payment_id', 'order_id'],
                ],
            ]);
    }
}
