<?php

namespace App\PaymentGateways\Strategies;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Str;

class PaypalGateway implements PaymentGatewayInterface
{
    public function process(Order $order, float $amount): array
    {
        // Simulate PayPal processing
        $success = rand(1, 100) > 5; // 95% success rate

        return [
            'success' => $success,
            'transaction_reference' => 'PP-' . Str::upper(Str::random(12)),
            'response' => [
                'message' => $success ? 'PayPal payment successful.' : 'PayPal payment failed due to insufficient funds.',
                'paypal_fee' => round($amount * 0.029 + 0.30, 2),
                'amount_processed' => $amount,
            ]
        ];
    }

    public function getName(): string
    {
        return 'paypal';
    }
}
