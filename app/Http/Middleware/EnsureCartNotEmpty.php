<?php

namespace App\Http\Middleware;

use App\Services\CartService;
use Closure;
use Illuminate\Http\Request;

class EnsureCartNotEmpty
{
    public function __construct(private CartService $cartService) {}

    public function handle(Request $request, Closure $next)
    {
        $cart = $this->cartService->totals(auth()->user());

        if ($cart['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        return $next($request);
    }
}
