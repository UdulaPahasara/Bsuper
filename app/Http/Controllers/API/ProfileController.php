<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService,
    ) {}

    public function show(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->profileService->getProfile($request->user()),
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $updated = $this->profileService->updateProfile($request->user(), $request->validated());

        return response()->json([
            'status' => 'success',
            'message' => 'Profile updated successfully.',
            'data' => $updated,
        ]);
    }
}

