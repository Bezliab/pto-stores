<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderRepository implements OrderRepositoryInterface
{
    public function create(array $data): Order
    {
        return Order::create($data);
    }

    public function findByNumber(string $orderNumber): Order
    {
        return Order::with(['items.product', 'payment', 'user'])->where('order_number', $orderNumber)->firstOrFail();
    }

    public function forUser(User $user, int $perPage = 10): LengthAwarePaginator
    {
        return $user->orders()->with(['items', 'payment'])->latest()->paginate($perPage);
    }

    public function paginate(array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return Order::with(['user', 'items', 'payment'])
            ->when($filters['status'] ?? null, fn($q, $s) => $q->where('status', $s))
            ->when($filters['search'] ?? null, fn($q, $s) => $q->where('order_number', 'like', "%{$s}%")->orWhereHas('user', fn($q) => $q->where('email', 'like', "%{$s}%")))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function updateStatus(Order $order, string $status): Order
    {
        $order->update(['status' => $status]);
        return $order;
    }

    public function revenueByPeriod(string $start, string $end): float
    {
        return Order::where('status', '!=', Order::STATUS_CANCELLED)
            ->whereBetween('created_at', [$start, $end])
            ->sum('total');
    }
}
