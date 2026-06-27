<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);
    }

    public function test_cannot_process_payment_for_pending_order()
    {
        $order = Order::create(['user_id' => $this->user->id, 'total_amount' => 100, 'status' => OrderStatus::PENDING]);

        $response = $this->withHeaders(['Authorization' => "Bearer {$this->token}"])
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_gateway' => 'credit_card',
                'payment_method' => 'Visa',
            ]);

        $response->assertStatus(422)
                 ->assertJsonPath('message', 'Payments may ONLY be processed when order status is confirmed.');
    }

    public function test_can_process_payment_for_confirmed_order()
    {
        $order = Order::create(['user_id' => $this->user->id, 'total_amount' => 100, 'status' => OrderStatus::CONFIRMED]);

        $response = $this->withHeaders(['Authorization' => "Bearer {$this->token}"])
            ->postJson('/api/payments', [
                'order_id' => $order->id,
                'payment_gateway' => 'credit_card',
                'payment_method' => 'Visa',
            ]);

        $response->assertStatus(201);
    }
}
