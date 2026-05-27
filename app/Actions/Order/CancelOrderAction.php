<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Services\OrderService;

class CancelOrderAction
{
    public function __construct(private OrderService $orderService) {}

    public function execute(Order $order): Order
    {
        throw_unless($order->canBeCancelled(), \Exception::class, 'This order cannot be cancelled.');
        return $this->orderService->updateStatus($order, Order::STATUS_CANCELLED);
    }
}
