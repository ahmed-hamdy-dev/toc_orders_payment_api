<?php

namespace App\PaymentGateways\Strategies;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Order;
use Illuminate\Support\Str;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function process(Order $order, float $amount): array
    {
        // Simulate a credit card payment processing
        $success = rand(1, 100) > 10; // 90% success rate

        return [
            'success' => $success,
            'transaction_reference' => 'CC-' . Str::upper(Str::random(10)),
            'response' => [
                'message' => $success ? 'Credit Card payment successful.' : 'Credit Card payment failed.',
                'code' => $success ? '000' : 'E01',
                'amount_processed' => $amount,
            ]
        ];
    }

    public function getName(): string
    {
        return 'credit_card';
    }
}
