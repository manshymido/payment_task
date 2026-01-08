<?php

namespace App\Repositories\Eloquent;

use App\Models\Payment;
use App\Repositories\Contracts\PaymentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class PaymentRepository implements PaymentRepositoryInterface
{
    private const DEFAULT_RELATIONS = ['order'];

    public function create(array $data): Payment
    {
        return Payment::create($data);
    }

    public function findById(int $id): ?Payment
    {
        return $this->withRelations()->find($id);
    }

    public function findByOrder(int $orderId): Collection
    {
        return $this->withRelations()
            ->where('order_id', $orderId)
            ->latest()
            ->get();
    }

    public function findAll(): Collection
    {
        return $this->withRelations()->latest()->get();
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->withRelations()
            ->latest()
            ->paginate($perPage);
    }

    private function withRelations()
    {
        return Payment::with(self::DEFAULT_RELATIONS);
    }
}
