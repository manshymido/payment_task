<?php

namespace App\Services;

use App\Exceptions\OrderException;
use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface $orderRepository
    ) {
    }

    public function createOrder(array $data): Order
    {
        $items = $data['items'] ?? [];
        $total = $this->calculateTotal($items);

        $orderData = [
            'user_id' => $data['user_id'],
            'total' => $total,
            'status' => 'pending',
        ];

        $order = $this->orderRepository->create($orderData);

        $this->syncOrderItems($order, $items);

        return $order->load(['user', 'items', 'payments']);
    }

    public function updateOrder(Order $order, array $data): Order
    {
        if (isset($data['items'])) {
            $this->syncOrderItems($order, $data['items']);
            $data['total'] = $this->calculateTotal($data['items']);
        }

        return $this->orderRepository->update($order, $data);
    }

    public function deleteOrder(Order $order): bool
    {
        if (!$order->canBeDeleted()) {
            throw new OrderException('Cannot delete order with associated payments.');
        }

        return $this->orderRepository->delete($order);
    }

    public function getOrder(int $id): ?Order
    {
        return $this->orderRepository->findById($id);
    }

    public function getOrders(?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        if ($status) {
            return $this->orderRepository->paginateByStatus($status, $perPage);
        }

        return $this->orderRepository->paginate($perPage);
    }

    public function calculateTotal(array $items): float
    {
        $total = 0;

        foreach ($items as $item) {
            $quantity = $item['quantity'] ?? 0;
            $price = $item['price'] ?? 0;
            $total += $quantity * $price;
        }

        return round($total, 2);
    }

    private function syncOrderItems(Order $order, array $items): void
    {
        $order->items()->delete();

        foreach ($items as $item) {
            $order->items()->create([
                'product_name' => $item['product_name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }
    }
}
