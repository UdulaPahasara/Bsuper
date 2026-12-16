<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderTrackingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function __construct(
        private readonly OrderTrackingService $trackingService,
    ) {}

    public function show(Request $request, int $order): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->trackingService->getOrderTimeline($request->user(), $order),
        ]);
    }
}

