<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;

class OrderController extends Controller
{
    public function __construct(
        private OrderService $orderService
    ) {
    }

    /**
     * GET /api/orders
     */
    public function index(): JsonResponse
    {
        $orders = Order::with('items.product')
            ->latest()
            ->paginate(10);

        return response()->json([
            'message' => 'Orders retrieved successfully.',
            'data' => OrderResource::collection($orders),
            'meta' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'per_page' => $orders->perPage(),
                'total' => $orders->total(),
            ]
        ]);
    }

    /**
     * POST /api/orders
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->create(
            $request->validated()
        );

        return response()->json([
            'message' => 'Order created successfully.',
            'data' => new OrderResource(
                $order->load('items.product')
            )
        ], 201);
    }

    /**
     * GET /api/orders/{id}
     */
    public function show(Order $order): JsonResponse
    {
        $order->load('items.product');

        return response()->json([
            'message' => 'Order retrieved successfully.',
            'data' => new OrderResource($order)
        ]);
    }
}