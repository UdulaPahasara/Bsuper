<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAddressRequest;
use App\Http\Requests\UpdateAddressRequest;
use App\Models\CustomerAddress;
use App\Services\AddressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function __construct(
        private readonly AddressService $addressService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->addressService->listForUser($request->user()),
        ]);
    }

    public function store(StoreAddressRequest $request): JsonResponse
    {
        $address = $this->addressService->createForUser($request->user(), $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Address created successfully.',
            'data' => $address,
        ], 201);
    }

    public function update(UpdateAddressRequest $request, CustomerAddress $address): JsonResponse
    {
        $updated = $this->addressService->updateForUser($request->user(), $address, $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Address updated successfully.',
            'data' => $updated,
        ]);
    }

    public function destroy(Request $request, CustomerAddress $address): JsonResponse
    {
        $this->addressService->deleteForUser($request->user(), $address);

        return response()->json([
            'status' => 'success',
            'message' => 'Address deleted successfully.',
        ]);
    }

    public function setDefault(Request $request, CustomerAddress $address): JsonResponse
    {
        $updated = $this->addressService->setDefaultForUser($request->user(), $address);

        return response()->json([
            'status' => 'success',
            'message' => 'Default address updated successfully.',
            'data' => $updated,
        ]);
    }
}

