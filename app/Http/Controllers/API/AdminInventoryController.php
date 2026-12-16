<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdjustStockRequest;
use App\Services\InventoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminInventoryController extends Controller
{
    public function __construct(
        private readonly InventoryService $inventoryService,
    ) {}

    public function overview(Request $request): JsonResponse
    {
        $filters = $request->only(['search', 'filter']);

        return response()->json([
            'status' => 'success',
            'data' => $this->inventoryService->overview($filters),
        ]);
    }

    public function lowStock(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->inventoryService->lowStock(),
        ]);
    }

    public function adjustments(Request $request): JsonResponse
    {
        $productId = $request->query('product_id');

        return response()->json([
            'status' => 'success',
            'data' => $this->inventoryService->adjustments(
                $productId !== null ? (int) $productId : null
            ),
        ]);
    }

    public function adjust(AdjustStockRequest $request): JsonResponse
    {
        $adjustment = $this->inventoryService->adjustStock(
            $request->user(),
            $request->validated(),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Stock adjusted successfully.',
            'data' => $adjustment,
        ], 201);
    }
}

