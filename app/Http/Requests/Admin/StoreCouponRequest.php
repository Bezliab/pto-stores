<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreCouponRequest extends FormRequest
{
    public function authorize(): bool { return auth()->user()?->isAdmin(); }

    public function rules(): array
    {
        $couponId = $this->route('coupon')?->id;
        return [
            'code'       => ['required', 'string', 'max:50', 'unique:coupons,code,' . $couponId],
            'type'       => ['required', 'in:fixed,percentage'],
            'value'      => ['required', 'numeric', 'min:0'],
            'min_order'  => ['nullable', 'numeric', 'min:0'],
            'max_uses'   => ['nullable', 'integer', 'min:1'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'is_active'  => ['boolean'],
        ];
    }
}
