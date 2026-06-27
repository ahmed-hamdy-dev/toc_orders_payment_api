<?php

namespace App\Services;

use App\DTO\OrderDTO;
use App\Enums\OrderStatus;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class OrderService
{
    /**
     * Create a new order with items.
     *
     * @param OrderDTO $orderDTO
     * @return Order
     * @throws Exception
     */
    public function createOrder(OrderDTO $orderDTO): Order
    {
        return DB::transaction(function () use ($orderDTO) {
            $order = Order::create([
                'user_id' => $orderDTO->userId,
                'status' => OrderStatus::PENDING,
                'total_amount' => 0,
            ]);

            $totalAmount = 0;

            foreach ($orderDTO->items as $itemDTO) {
                $subtotal = $itemDTO->getSubtotal();
                $order->items()->create([
                    'product_name' => $itemDTO->productName,
                    'quantity' => $itemDTO->quantity,
                    'price' => $itemDTO->price,
                    'subtotal' => $subtotal,
                ]);

                $totalAmount += $subtotal;
            }

            $order->update(['total_amount' => $totalAmount]);

            return $order->load('items');
        });
    }

    /**
     * Update an order and recalculate totals.
     *
     * @param Order $order
     * @param array $data
     * @return Order
     */
    public function updateOrder(Order $order, array $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            if (isset($data['status'])) {
                $order->status = OrderStatus::from($data['status']);
            }

            if (isset($data['items'])) {
                // Remove existing items and add new ones
                $order->items()->delete();
                $totalAmount = 0;

                foreach ($data['items'] as $itemData) {
                    $subtotal = $itemData['quantity'] * $itemData['price'];
                    $order->items()->create([
                        'product_name' => $itemData['product_name'],
                        'quantity' => $itemData['quantity'],
                        'price' => $itemData['price'],
                        'subtotal' => $subtotal,
                    ]);

                    $totalAmount += $subtotal;
                }

                $order->total_amount = $totalAmount;
            }

            $order->save();

            return $order->load('items');
        });
    }

    /**
     * Delete an order if it has no payments.
     *
     * @param Order $order
     * @return bool
     * @throws Exception
     */
    public function deleteOrder(Order $order): bool
    {
        // dd("Delete Order");
        if ($order->payments()->exists()) {
            throw new Exception("Cannot delete order with associated payments.");
        }

        return $order->delete();
    }

    /**
     * Get paginated orders.
     *
     * @param int $perPage
     * @param string|null $status
     * @return LengthAwarePaginator
     */
    public function getOrders(int $perPage = 15, ?string $status = null): LengthAwarePaginator
    {
        $query = Order::with('items');

        if ($status) {
            $query->where('status', $status);
        }

        return $query->paginate($perPage);
    }
}
