<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return auth()->user()?->isAdmin(); }

    public function rules(): array
    {
        $productId = $this->route('product')?->id;

        return [
            'category_id'       => ['required', 'exists:categories,id'],
            'name'              => ['required', 'string', 'max:255'],
            'description'       => ['required', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'price'             => ['required', 'numeric', 'min:0'],
            'compare_price'     => ['nullable', 'numeric', 'min:0', 'gt:price'],
            'stock'             => ['required', 'integer', 'min:0'],
            'sku'               => ['nullable', 'string', 'unique:products,sku,' . $productId],
            'images.*'          => ['nullable', 'image', 'max:2048'],
            'is_featured'       => ['boolean'],
            'is_active'         => ['boolean'],
            'weight'            => ['nullable', 'numeric'],
            'meta_title'        => ['nullable', 'string', 'max:255'],
            'meta_description'  => ['nullable', 'string', 'max:500'],
        ];
    }
}
