<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function getRedirectUrl(): string
    {
        return route('home').'#enquiry';
    }

    /**
     * Validation rules for incoming kit sample enquiries.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'club' => ['required', 'string', 'max:160'],
            'sport' => ['required', 'string', Rule::in(config('wellsports.enquiry_sports'))],
            'quantity' => ['required', 'string', 'max:80'],
            'shipping_option' => ['required', 'string', Rule::in(array_keys(config('wellsports.shipping_options')))],
            'details' => ['required', 'string', 'max:3000'],
            'artwork' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,ai,eps,svg,webp', 'max:10240'],
            'consent' => ['accepted'],
        ];
    }
}
