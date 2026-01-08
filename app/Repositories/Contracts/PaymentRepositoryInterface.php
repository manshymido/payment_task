<?php

namespace App\Repositories\Contracts;

use App\Models\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;

    public function findById(int $id): ?Payment;

    public function findByOrder(int $orderId): Collection;

    public function findAll(): Collection;

    public function paginate(int $perPage = 15): LengthAwarePaginator;
}
