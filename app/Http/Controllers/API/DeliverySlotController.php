<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DeliverySlotService;
use Illuminate\Http\JsonResponse;

class DeliverySlotController extends Controller
{
    public function __construct(
        private readonly DeliverySlotService $deliverySlotService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->deliverySlotService->listAvailable(),
        ]);
    }
}

