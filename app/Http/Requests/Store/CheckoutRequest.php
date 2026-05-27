<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array
    {
        return [
            'first_name'   => ['required', 'string', 'max:100'],
            'last_name'    => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email'],
            'phone'        => ['required', 'string', 'max:20'],
            'address_line1'=> ['required', 'string', 'max:255'],
            'address_line2'=> ['nullable', 'string', 'max:255'],
            'city'         => ['required', 'string', 'max:100'],
            'state'        => ['required', 'string', 'max:100'],
            'coupon_code'  => ['nullable', 'string'],
            'notes'        => ['nullable', 'string', 'max:1000'],
            'save_address' => ['boolean'],
        ];
    }
}
