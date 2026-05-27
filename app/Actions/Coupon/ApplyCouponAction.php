<?php

namespace App\Actions\Coupon;

use App\Services\CouponService;

class ApplyCouponAction
{
    public function __construct(private CouponService $couponService) {}

    public function execute(string $code, float $subtotal): array
    {
        return $this->couponService->validate($code, $subtotal);
    }
}
