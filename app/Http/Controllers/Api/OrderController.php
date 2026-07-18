<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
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

        return ApiResponse::paginated(
            OrderResource::collection($orders)->resource,
            'Orders retrieved successfully.'
        );
    }

    /**
     * POST /api/orders
     */
    public function store(StoreOrderRequest $request): JsonResponse
    {
        $order = $this->orderService->create(
            $request->validated()
        );

        return ApiResponse::success(
            new OrderResource(
                $order->load('items.product')
            ),
            'Order created successfully.',
            201
        );
    }

    /**
     * GET /api/orders/{id}
     */
    public function show(Order $order): JsonResponse
    {
        $order->load('items.product');

        return ApiResponse::success(
            new OrderResource($order),
            'Order retrieved successfully.'
        );
    }
}