<?php

namespace App\Services;

use App\Models\Coupon;

class CouponService
{
    public function validate(string $code, float $subtotal): array
    {
        $coupon = Coupon::where('code', strtoupper($code))->first();

        if (!$coupon || !$coupon->isValid()) {
            return ['valid' => false, 'message' => 'Invalid or expired coupon code.'];
        }

        if ($coupon->min_order && $subtotal < $coupon->min_order) {
            return ['valid' => false, 'message' => "Minimum order of ₦" . number_format($coupon->min_order) . " required."];
        }

        $discount = $coupon->calculateDiscount($subtotal);

        return [
            'valid'    => true,
            'coupon'   => $coupon,
            'discount' => $discount,
            'message'  => "Coupon applied! You saved ₦" . number_format($discount),
        ];
    }

    public function incrementUsage(Coupon $coupon): void
    {
        $coupon->increment('used_count');
    }
}
