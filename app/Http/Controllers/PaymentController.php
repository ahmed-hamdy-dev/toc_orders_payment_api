<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Order;
use App\Models\Payment;
use App\Services\PaymentService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        private readonly PaymentService $paymentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Payment::query();

        if ($request->has('status')) {
            $query->where('payment_status', $request->status);
        }

        if ($request->has('gateway')) {
            $query->where('payment_gateway', $request->gateway);
        }

        if ($request->has('method')) {
            $query->where('payment_method', $request->method);
        }

        $perPage = (int) $request->query('per_page', 15);
        $payments = $query->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Payments retrieved successfully',
            'data' => PaymentResource::collection($payments->items()),
            'meta' => [
                'current_page' => $payments->currentPage(),
                'last_page' => $payments->lastPage(),
                'per_page' => $payments->perPage(),
                'total' => $payments->total(),
            ],
            'links' => [
                'first' => $payments->url(1),
                'last' => $payments->url($payments->lastPage()),
                'prev' => $payments->previousPageUrl(),
                'next' => $payments->nextPageUrl(),
            ]
        ]);
    }

    public function store(StorePaymentRequest $request): JsonResponse
    {
        $order = Order::findOrFail($request->order_id);

        try {
            $payment = $this->paymentService->processPayment(
                $order,
                $request->payment_gateway,
                $request->payment_method
            );

            return $this->successResponse('Payment processed successfully', new PaymentResource($payment), 201);
        } catch (\Exception $e) {
            return $this->errorResponse($e->getMessage(), [], 422);
        }
    }

    public function show(Payment $payment): JsonResponse
    {
        return $this->successResponse('Payment retrieved successfully', new PaymentResource($payment));
    }

    public function getOrderPayments(Order $order): JsonResponse
    {
        return $this->successResponse(
            'Order payments retrieved successfully', 
            PaymentResource::collection($order->payments)
        );
    }
}
