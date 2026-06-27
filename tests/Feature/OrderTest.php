<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->token = auth('api')->login($this->user);
    }

    public function test_user_can_create_order()
    {
        $response = $this->withHeaders(['Authorization' => "Bearer {$this->token}"])
            ->postJson('/api/orders', [
                'items' => [
                    ['product_name' => 'Laptop', 'quantity' => 1, 'price' => 1000],
                    ['product_name' => 'Mouse', 'quantity' => 2, 'price' => 50],
                ]
            ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.total_amount', '1100.00');
                 
        $this->assertDatabaseHas('orders', ['user_id' => $this->user->id, 'total_amount' => 1100]);
        $this->assertDatabaseHas('order_items', ['product_name' => 'Laptop', 'subtotal' => 1000]);
    }
}
