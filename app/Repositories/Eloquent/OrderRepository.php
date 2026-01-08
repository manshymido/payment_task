<?php

namespace App\Repositories\Eloquent;

use App\Models\Order;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class OrderRepository implements OrderRepositoryInterface
{
    private const DEFAULT_RELATIONS = ['user', 'items', 'payments'];

    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function update(Order $order, array $data): Order
    {
        $order->update($data);
        return $order->fresh(self::DEFAULT_RELATIONS);
    }

    public function delete(Order $order): bool
    {
        return $order->delete();
    }

    public function findById(int $id): ?Order
    {
        return $this->withRelations()->find($id);
    }

    public function findByStatus(string $status): Collection
    {
        return $this->withRelations()
            ->where('status', $status)
            ->get();
    }

    public function findWithPayments(int $id): ?Order
    {
        return $this->findById($id);
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->withRelations()
            ->latest()
            ->paginate($perPage);
    }

    public function paginateByStatus(string $status, int $perPage = 15): LengthAwarePaginator
    {
        return $this->withRelations()
            ->where('status', $status)
            ->latest()
            ->paginate($perPage);
    }

    private function withRelations()
    {
        return Order::with(self::DEFAULT_RELATIONS);
    }
}
