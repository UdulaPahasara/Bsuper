<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AssignDeliveryRequest;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Services\OrderManagementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly OrderManagementService $orderManagement,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $filters = $request->only(['status', 'payment_status', 'search']);

        return response()->json([
            'status' => 'success',
            'data' => $this->orderManagement->listAll($filters),
        ]);
    }

    public function show(int $order): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderManagement->getOrder($order),
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, int $order): JsonResponse
    {
        $validated = $request->validated();

        $updated = $this->orderManagement->updateStatus(
            $request->user(),
            $order,
            (string) $validated['status'],
            $validated['note'] ?? null,
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Order status updated successfully.',
            'data' => $updated,
        ]);
    }

    public function assignDelivery(AssignDeliveryRequest $request, int $order): JsonResponse
    {
        $updated = $this->orderManagement->assignDelivery(
            $request->user(),
            $order,
            $request->validated(),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Delivery details updated successfully.',
            'data' => $updated,
        ]);
    }
}

