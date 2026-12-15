<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CancelOrderRequest;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderService->listOrders($request->user()),
        ]);
    }

    public function show(Request $request, Order $order): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderService->getOrder($request->user(), $order),
        ]);
    }

    public function cancel(CancelOrderRequest $request, Order $order): JsonResponse
    {
        $cancelled = $this->orderService->cancelOrder($request->user(), $order);

        return response()->json([
            'status' => 'success',
            'message' => 'Order cancelled successfully.',
            'data' => $cancelled,
        ]);
    }
}

