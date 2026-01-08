<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;

    public function update(Order $order, array $data): Order;

    public function delete(Order $order): bool;

    public function findById(int $id): ?Order;

    public function findByStatus(string $status): Collection;

    public function findWithPayments(int $id): ?Order;

    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function paginateByStatus(string $status, int $perPage = 15): LengthAwarePaginator;
}
