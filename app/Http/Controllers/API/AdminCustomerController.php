<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AdminCustomerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminCustomerController extends Controller
{
    public function __construct(
        private readonly AdminCustomerService $customerService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $search = $request->query('search');

        return response()->json([
            'status' => 'success',
            'data' => $this->customerService->list(
                $search !== null ? (string) $search : null
            ),
        ]);
    }

    public function show(int $customer): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->customerService->show($customer),
        ]);
    }

    public function destroy(int $customer): JsonResponse
    {
        $this->customerService->delete($customer);

        return response()->json([
            'status' => 'success',
            'message' => 'Customer deleted successfully.',
        ]);
    }
}

