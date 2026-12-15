<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\AuthRepository;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class AuthService
{
    public function __construct(
        private readonly AuthRepository $authRepository,
    ) {}

    /**
     * @param array<string, mixed> $data
     * @return array{user: User, token: string}
     */
    public function register(array $data): array
    {
        $user = $this->authRepository->createUser([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => 'customer',
            'password' => Hash::make((string) $data['password']),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    /**
     * @param array<string, mixed> $data
     * @return array{user: User, token: string}
     */
    public function login(array $data): array
    {
        $user = $this->authRepository->findByEmail((string) $data['email']);

        if ($user === null || ! Hash::check((string) $data['password'], $user->password)) {
            abort(401, 'Invalid credentials.');
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()?->delete();
    }

    public function changePassword(User $user, string $currentPassword, string $newPassword): void
    {
        if (! Hash::check($currentPassword, $user->password)) {
            abort(422, 'Current password is incorrect.');
        }

        $this->authRepository->updatePassword($user, Hash::make($newPassword));
    }

    /**
     * @return array<string, string>
     */
    public function forgotPassword(string $email): array
    {
        $user = $this->authRepository->findByEmail($email);

        if ($user === null) {
            abort(404, 'User not found.');
        }

        $token = Password::broker()->createToken($user);

        $payload = [
            'message' => 'Password reset token generated successfully.',
        ];

        if (app()->environment(['local', 'testing'])) {
            $payload['reset_token'] = $token;
        }

        return $payload;
    }

    /**
     * @param array<string, mixed> $data
     */
    public function resetPassword(array $data): void
    {
        $status = Password::broker()->reset(
            [
                'email' => $data['email'],
                'token' => $data['token'],
                'password' => $data['password'],
            ],
            function (User $user, string $password): void {
                $this->authRepository->updatePassword($user, Hash::make($password));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            abort(422, __($status));
        }
    }
}

