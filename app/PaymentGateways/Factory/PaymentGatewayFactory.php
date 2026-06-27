<?php

namespace App\PaymentGateways\Factory;

use App\Contracts\PaymentGatewayInterface;
use App\PaymentGateways\Strategies\CreditCardGateway;
use App\PaymentGateways\Strategies\PaypalGateway;
use Exception;

class PaymentGatewayFactory
{
    /**
     * Resolve the appropriate payment gateway.
     *
     * @param string $gatewayName
     * @return PaymentGatewayInterface
     * @throws Exception
     */
    public function resolve(string $gatewayName): PaymentGatewayInterface
    {
        return match ($gatewayName) {
            'credit_card' => new CreditCardGateway(),
            'paypal' => new PaypalGateway(),
            default => throw new Exception("Payment gateway [{$gatewayName}] is not supported."),
        };
    }
}
