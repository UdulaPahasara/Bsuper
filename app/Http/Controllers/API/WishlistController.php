<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWishlistRequest;
use App\Services\WishlistService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function __construct(
        private readonly WishlistService $wishlistService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->wishlistService->listForUser($request->user()),
        ]);
    }

    public function store(StoreWishlistRequest $request): JsonResponse
    {
        $item = $this->wishlistService->addForUser(
            $request->user(),
            (int) $request->validated('product_id'),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Product added to wishlist.',
            'data' => $item,
        ], 201);
    }

    public function destroy(Request $request, int $productId): JsonResponse
    {
        $this->wishlistService->removeForUser($request->user(), $productId);

        return response()->json([
            'status' => 'success',
            'message' => 'Product removed from wishlist.',
        ]);
    }
}

