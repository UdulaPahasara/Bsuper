<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\CustomerAddress;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndProfileApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_login_change_password_and_logout(): void
    {
        // Register
        $registerResponse = $this->postJson('/api/auth/register', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'phone' => '0123456780',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.user.email', 'jane@example.com')
            ->assertJsonPath('data.user.role', 'customer')
            ->assertJsonStructure(['data' => ['user', 'token']]);

        // Login
        $loginResponse = $this->postJson('/api/auth/login', [
            'email' => 'jane@example.com',
            'password' => 'secret1234',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['data' => ['user', 'token']]);

        $token = $loginResponse->json('data.token');

        // Change password
        $this->withToken($token)
            ->postJson('/api/auth/change-password', [
                'current_password' => 'secret1234',
                'password' => 'newpass1234',
                'password_confirmation' => 'newpass1234',
            ])
            ->assertStatus(200);

        // Logout
        $this->withToken($token)
            ->postJson('/api/auth/logout')
            ->assertStatus(200);

        // Login with new password
        $this->postJson('/api/auth/login', [
            'email' => 'jane@example.com',
            'password' => 'newpass1234',
        ])->assertStatus(200);
    }

    public function test_forgot_and_reset_password(): void
    {
        User::query()->create([
            'name' => 'Bob',
            'email' => 'bob@example.com',
            'phone' => '0199999999',
            'role' => 'customer',
            'password' => 'oldpass123',
        ]);

        $forgotResponse = $this->postJson('/api/auth/forgot-password', [
            'email' => 'bob@example.com',
        ]);

        $forgotResponse->assertStatus(200);
        $resetToken = $forgotResponse->json('data.reset_token');
        $this->assertNotEmpty($resetToken);

        $this->postJson('/api/auth/reset-password', [
            'email' => 'bob@example.com',
            'token' => $resetToken,
            'password' => 'resetpass123',
            'password_confirmation' => 'resetpass123',
        ])->assertStatus(200);

        $this->postJson('/api/auth/login', [
            'email' => 'bob@example.com',
            'password' => 'resetpass123',
        ])->assertStatus(200);
    }

    public function test_profile_and_saved_addresses_with_single_default_and_ownership(): void
    {
        $user = User::query()->create([
            'name' => 'Alice',
            'email' => 'alice@example.com',
            'phone' => '0111111111',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $otherUser = User::query()->create([
            'name' => 'Other',
            'email' => 'other@example.com',
            'phone' => '0222222222',
            'role' => 'customer',
            'password' => 'password123',
        ]);

        $otherAddress = CustomerAddress::query()->create([
            'user_id' => $otherUser->id,
            'recipient_name' => 'Other',
            'phone' => '0222222222',
            'address_line' => '99 Other St',
            'city' => 'KL',
            'postal_code' => '50000',
            'is_default' => true,
        ]);

        Sanctum::actingAs($user);

        // View & update profile
        $this->getJson('/api/profile')
            ->assertStatus(200)
            ->assertJsonPath('data.email', 'alice@example.com');

        $this->putJson('/api/profile', [
            'name' => 'Alice Updated',
            'email' => 'alice@example.com',
            'phone' => '0111111111',
        ])->assertStatus(200)
            ->assertJsonPath('data.name', 'Alice Updated');

        // Create two addresses, second marked default
        $addr1 = $this->postJson('/api/addresses', [
            'recipient_name' => 'Alice Home',
            'phone' => '0111111111',
            'address_line' => '12 Main St',
            'city' => 'KL',
            'postal_code' => '50000',
            'is_default' => true,
        ])->assertStatus(201)->json('data.id');

        $addr2 = $this->postJson('/api/addresses', [
            'recipient_name' => 'Alice Office',
            'phone' => '0111111111',
            'address_line' => '45 Work Ave',
            'city' => 'KL',
            'postal_code' => '50450',
            'is_default' => true,
        ])->assertStatus(201)->json('data.id');

        $this->assertFalse(CustomerAddress::query()->find($addr1)->is_default);
        $this->assertTrue(CustomerAddress::query()->find($addr2)->is_default);

        // Set default back to addr1
        $this->patchJson("/api/addresses/{$addr1}/default")
            ->assertStatus(200)
            ->assertJsonPath('data.is_default', true);

        $this->assertTrue(CustomerAddress::query()->find($addr1)->is_default);
        $this->assertFalse(CustomerAddress::query()->find($addr2)->is_default);

        // Ownership enforced
        $this->deleteJson("/api/addresses/{$otherAddress->id}")
            ->assertStatus(403);
    }
}

