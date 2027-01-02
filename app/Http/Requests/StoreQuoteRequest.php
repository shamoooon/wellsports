<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function getRedirectUrl(): string
    {
        return route('products.show', $this->route('product')).'#quote';
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'company' => ['required', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'quantity' => ['required', 'string', 'max:80'],
            'shipping_option' => ['nullable', 'string', Rule::in(array_keys(config('wellsports.shipping_options')))],
            'details' => ['required', 'string', 'max:3000'],
            'artwork' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,ai,eps,svg,webp', 'max:10240'],
            'consent' => ['accepted'],
        ];
    }
}
