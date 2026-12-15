<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\DirectPayWebhookService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DirectPayWebhookController extends Controller
{
    public function __construct(
        private readonly DirectPayWebhookService $webhookService,
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $result = $this->webhookService->handle($request);

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
            'data' => $result,
        ]);
    }
}

