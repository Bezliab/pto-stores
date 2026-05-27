<?php

namespace App\Repositories\Contracts;

use App\Models\Order;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrderRepositoryInterface
{
    public function create(array $data): Order;
    public function findByNumber(string $orderNumber): Order;
    public function forUser(User $user, int $perPage = 10): LengthAwarePaginator;
    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator;
    public function updateStatus(Order $order, string $status): Order;
    public function revenueByPeriod(string $start, string $end): float;
}
