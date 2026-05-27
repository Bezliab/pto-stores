<?php

namespace App\Http\Requests\Store;

use Illuminate\Foundation\Http\FormRequest;

class ReviewRequest extends FormRequest
{
    public function authorize(): bool { return auth()->check(); }

    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'title'  => ['required', 'string', 'max:150'],
            'body'   => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }
}
