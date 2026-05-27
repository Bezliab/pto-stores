<?php

namespace App\Actions\Order;

use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;

class PlaceOrderAction
{
    public function __construct(private OrderService $orderService) {}

    public function execute(User $user, array $data): Order
    {
        return $this->orderService->placeOrder($user, $data);
    }
}
