<?php

namespace App\Actions\Cart;

use App\Models\User;
use App\Services\CartService;

class RemoveFromCartAction
{
    public function __construct(private CartService $cartService) {}

    public function execute(User $user, int $productId): void
    {
        $this->cartService->remove($user, $productId);
    }
}
