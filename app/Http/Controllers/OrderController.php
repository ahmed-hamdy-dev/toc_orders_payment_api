<?php

namespace App\Http\Controllers;

use App\DTO\OrderDTO;
use App\DTO\OrderItemDTO;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $status = $request->query('status');
        $perPage = (int) $request->query('per_page', 15);

        $orders = $this->orderService->getOrders($perPage, $status);

        return response()->json([
            'success' => true,
            'message' => 'Orders retrieved successfully',
            'data' => OrderResource::collection($orders->items()),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ],
            'links' => [
                'first' => $orders->url(1),
                'last' => $orders->url($orders->lastPage()),
                'prev' => $orders->previousPageUrl(),
                'next' => $orders->nextPageUrl(),
            ]
        ]);
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        $itemsDTO = array_map(function ($item) {
            return new OrderItemDTO($item['product_name'], $item['quantity'], $item['price']);
        }, $request->items);

        $orderDTO = new OrderDTO(Auth::id(), $itemsDTO);

        $order = $this->orderService->createOrder($orderDTO);

        return $this->successResponse('Order created successfully', new OrderResource($order), 201);
    }

    public function show(Order $order): JsonResponse
    {
        return $this->successResponse('Order retrieved successfully', new OrderResource($order->load(['items', 'payments'])));
    }

    public function update(UpdateOrderRequest $request, Order $order): JsonResponse
    {
        $updatedOrder = $this->orderService->updateOrder($order, $request->validated());

        return $this->successResponse('Order updated successfully', new OrderResource($updatedOrder));
    }

    public function destroy(Order $order): JsonResponse
    {
        try {
            $this->orderService->deleteOrder($order);
            return $this->successResponse('Order deleted successfully', [], 204);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), [], 422);
        }
    }
}
