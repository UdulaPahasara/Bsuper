<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\InitiatePaymentRequest;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(
        private readonly PaymentService $paymentService,
    ) {}

    public function initiate(InitiatePaymentRequest $request): JsonResponse
    {
        $data = $this->paymentService->initiatePayment(
            $request->user(),
            (int) $request->validated('order_id'),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Payment initiated successfully.',
            'data' => $data,
        ], 201);
    }

    public function orderPayments(Request $request, int $order): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->paymentService->getOrderPayments($request->user(), $order),
        ]);
    }

    public function invoice(Request $request, int $order): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->paymentService->getInvoice($request->user(), $order),
        ]);
    }
}

