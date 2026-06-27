<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'payment_gateway' => ['required', 'string', 'in:paypal,credit_card'],
            'payment_method' => ['required', 'string', 'max:255'],
        ];
    }
}
