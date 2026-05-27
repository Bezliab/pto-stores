<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;

class CartService
{
    public function getItems(User $user): Collection
    {
        return Cart::with('product')->where('user_id', $user->id)->get();
    }

    public function add(User $user, int $productId, int $quantity = 1): Cart
    {
        $product = Product::findOrFail($productId);

        throw_if($product->stock < $quantity, \Exception::class, 'Insufficient stock.');

        $cartItem = Cart::where('user_id', $user->id)->where('product_id', $productId)->first();

        if ($cartItem) {
            $newQty = $cartItem->quantity + $quantity;
            throw_if($product->stock < $newQty, \Exception::class, 'Insufficient stock.');
            $cartItem->update(['quantity' => $newQty]);
            return $cartItem;
        }

        return Cart::create([
            'user_id'    => $user->id,
            'product_id' => $productId,
            'quantity'   => $quantity,
        ]);
    }

    public function update(User $user, int $productId, int $quantity): void
    {
        $product = Product::findOrFail($productId);
        throw_if($product->stock < $quantity, \Exception::class, 'Insufficient stock.');

        Cart::where('user_id', $user->id)->where('product_id', $productId)
            ->update(['quantity' => $quantity]);
    }

    public function remove(User $user, int $productId): void
    {
        Cart::where('user_id', $user->id)->where('product_id', $productId)->delete();
    }

    public function clear(User $user): void
    {
        Cart::where('user_id', $user->id)->delete();
    }

    public function totals(User $user): array
    {
        $items = $this->getItems($user);
        $subtotal = $items->sum(fn($item) => $item->product->price * $item->quantity);
        $shipping  = $subtotal >= 50000 ? 0 : 1500;

        return [
            'items'    => $items,
            'count'    => $items->sum('quantity'),
            'subtotal' => $subtotal,
            'shipping' => $shipping,
            'total'    => $subtotal + $shipping,
        ];
    }

    public function itemCount(User $user): int
    {
        return Cart::where('user_id', $user->id)->sum('quantity');
    }
}
