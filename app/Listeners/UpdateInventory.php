<?php

namespace App\Listeners;

use App\Events\OrderPlaced;

class UpdateInventory
{
    public function handle(OrderPlaced $event): void
    {
        // Stock is decremented in OrderService during transaction.
        // This listener can handle additional inventory logic (e.g. low-stock alerts).
        foreach ($event->order->items as $item) {
            if ($item->product && $item->product->stock <= 5) {
                \Log::warning("Low stock alert: Product #{$item->product_id} has {$item->product->stock} remaining.");
            }
        }
    }
}
