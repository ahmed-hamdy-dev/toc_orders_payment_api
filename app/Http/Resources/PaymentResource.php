<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // dd($this->order_id);
        // dd($this->amount);
        return [
            'id' => $this->id,
            'order_id' => $this->order_id,
            'payment_gateway' => $this->payment_gateway,
            'payment_method' => $this->payment_method,
            'payment_status' => $this->payment_status->value,
            'transaction_reference' => $this->transaction_reference,
            'gateway_response' => $this->gateway_response,
            'amount' => $this->amount,
            'processed_at' => $this->processed_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
