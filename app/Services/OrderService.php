<?php

namespace App\Services;

use App\Events\OrderPlaced;
use App\Models\Order;
use App\Models\User;
use App\Repositories\Contracts\OrderRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        private OrderRepositoryInterface   $orderRepo,
        private ProductRepositoryInterface $productRepo,
        private CartService                $cartService,
        private CouponService              $couponService,
    ) {}

    public function placeOrder(User $user, array $data): Order
    {
        return DB::transaction(function () use ($user, $data) {
            $cart = $this->cartService->totals($user);

            throw_if($cart['items']->isEmpty(), \Exception::class, 'Your cart is empty.');

            $discount = 0;
            $couponId = null;

            if (!empty($data['coupon_code'])) {
                $result = $this->couponService->validate($data['coupon_code'], $cart['subtotal']);
                if ($result['valid']) {
                    $discount = $result['discount'];
                    $couponId = $result['coupon']->id;
                    $this->couponService->incrementUsage($result['coupon']);
                }
            }

            $total = $cart['subtotal'] - $discount + $cart['shipping'];

            $order = $this->orderRepo->create([
                'user_id'          => $user->id,
                'coupon_id'        => $couponId,
                'status'           => Order::STATUS_PENDING,
                'subtotal'         => $cart['subtotal'],
                'discount'         => $discount,
                'shipping'         => $cart['shipping'],
                'total'            => $total,
                'shipping_address' => $data['shipping_address'],
                'notes'            => $data['notes'] ?? null,
            ]);

            foreach ($cart['items'] as $item) {
                $order->items()->create([
                    'product_id'    => $item->product_id,
                    'product_name'  => $item->product->name,
                    'product_image' => $item->product->main_image,
                    'price'         => $item->product->price,
                    'quantity'      => $item->quantity,
                    'total'         => $item->product->price * $item->quantity,
                ]);
                $this->productRepo->decrementStock($item->product_id, $item->quantity);
            }

            $this->cartService->clear($user);

            event(new OrderPlaced($order));

            return $order;
        });
    }

    public function updateStatus(Order $order, string $status): Order
    {
        return $this->orderRepo->updateStatus($order, $status);
    }
}
