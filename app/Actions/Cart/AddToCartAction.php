<?php

namespace App\Actions\Cart;

use App\Models\User;
use App\Services\CartService;

class AddToCartAction
{
    public function __construct(private CartService $cartService) {}

    public function execute(User $user, int $productId, int $quantity = 1): void
    {
        $this->cartService->add($user, $productId, $quantity);
    }
}
