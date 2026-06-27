<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\PaymentGateways\Factory\PaymentGatewayFactory;
use Exception;
use Illuminate\Support\Facades\DB;

class PaymentService
{
    public function __construct(
        private readonly PaymentGatewayFactory $gatewayFactory
    ) {}

    /**
     * Process a payment for an order.
     *
     * @param Order $order
     * @param string $gatewayName
     * @param string $method
     * @return Payment
     * @throws Exception
     */
    public function processPayment(Order $order, string $gatewayName, string $method): Payment
    {
        if ($order->status !== OrderStatus::CONFIRMED) {
            throw new Exception("Payments may ONLY be processed when order status is confirmed.");
        }

        $gateway = $this->gatewayFactory->resolve($gatewayName);

        // Record pending payment
        $payment = $order->payments()->create([
            'payment_gateway' => $gateway->getName(),
            'payment_method' => $method,
            'payment_status' => PaymentStatus::PENDING,
            'amount' => $order->total_amount,
        ]);

        try {
            // Process the payment
            $result = $gateway->process($order, $order->total_amount);

            $payment->update([
                'payment_status' => $result['success'] ? PaymentStatus::SUCCESSFUL : PaymentStatus::FAILED,
                'transaction_reference' => $result['transaction_reference'] ?? null,
                'gateway_response' => $result['response'] ?? null,
                'processed_at' => now(),
            ]);

            if ($result['success']) {
                event(new \App\Events\OrderPaymentProcessed($order, $payment));
            }

            return $payment;

        } catch (Exception $e) {
            // dd($e->getMessage());
            $payment->update([
                'payment_status' => PaymentStatus::FAILED,
                'gateway_response' => ['error' => $e->getMessage()],
                'processed_at' => now(),
            ]);

            throw $e;
        }
    }
}
