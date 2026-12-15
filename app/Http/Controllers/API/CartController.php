<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AddCartItemRequest;
use App\Http\Requests\UpdateCartItemRequest;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->cartService->getCart($request->user()),
        ]);
    }

    public function storeItem(AddCartItemRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $cart = $this->cartService->addItem(
            $request->user(),
            (int) $validated['product_id'],
            (int) $validated['quantity'],
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Item added to cart.',
            'data' => $cart,
        ], 201);
    }

    public function updateItem(UpdateCartItemRequest $request, int $itemId): JsonResponse
    {
        $cart = $this->cartService->updateItem(
            $request->user(),
            $itemId,
            (int) $request->validated('quantity'),
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Cart item updated.',
            'data' => $cart,
        ]);
    }

    public function destroyItem(Request $request, int $itemId): JsonResponse
    {
        $cart = $this->cartService->removeItem($request->user(), $itemId);

        return response()->json([
            'status' => 'success',
            'message' => 'Cart item removed.',
            'data' => $cart,
        ]);
    }
}

