<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayInterface
{
    /**
     * Process the payment for a given order.
     *
     * @param Order $order
     * @param float $amount
     * @return array
     */
    public function process(Order $order, float $amount): array;

    /**
     * Get the gateway name.
     *
     * @return string
     */
    public function getName(): string;
}
