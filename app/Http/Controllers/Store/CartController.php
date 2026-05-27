<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View
    {
        $cart = $this->cartService->totals(auth()->user());
        return view('store.cart', $cart);
    }

    public function add(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate(['product_id' => 'required|exists:products,id', 'quantity' => 'integer|min:1']);

        try {
            $this->cartService->add(auth()->user(), $request->product_id, $request->integer('quantity', 1));
            $message = 'Item added to cart.';
        } catch (\Exception $e) {
            $message = $e->getMessage();
        }

        if ($request->wantsJson()) {
            return response()->json(['count' => $this->cartService->itemCount(auth()->user()), 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => 'required|exists:products,id', 'quantity' => 'required|integer|min:1']);

        try {
            $this->cartService->update(auth()->user(), $request->product_id, $request->quantity);
        } catch (\Exception $e) {
            return back()->withErrors($e->getMessage());
        }

        return back()->with('success', 'Cart updated.');
    }

    public function remove(Request $request): RedirectResponse
    {
        $request->validate(['product_id' => 'required|exists:products,id']);
        $this->cartService->remove(auth()->user(), $request->product_id);
        return back()->with('success', 'Item removed.');
    }
}
