<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PaymentProcessRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'amount_cents' => 'required|numeric|min:1',
            'currency' => 'required|string|in:EGP,USD',
            'shipping_data.email' => 'required|email',
            'shipping_data.first_name' => 'required|string|max:100',
            'shipping_data.last_name' => 'required|string|max:100',
            'shipping_data.phone_number' => 'required|string|min:10|max:15|regex:/^[0-9]+$/',
        ];
    }
}
