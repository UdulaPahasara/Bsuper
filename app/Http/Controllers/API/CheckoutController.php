<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ApplyPromoRequest;
use App\Http\Requests\CheckoutRequest;
use App\Services\OrderService;
use App\Services\PromoCodeService;
use Illuminate\Http\JsonResponse;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly PromoCodeService $promoCodeService,
        private readonly OrderService $orderService,
    ) {}

    public function applyPromo(ApplyPromoRequest $request): JsonResponse
    {
        $summary = $this->promoCodeService->applyToCurrentCart(
            $request->user(),
            (string) $request->validated('promo_code'),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Promo code applied successfully.',
            'data' => $summary,
        ]);
    }

    public function store(CheckoutRequest $request): JsonResponse
    {
        $order = $this->orderService->checkout(
            $request->user(),
            $request->validated(),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Order placed successfully.',
            'data' => $order,
        ], 201);
    }
}

