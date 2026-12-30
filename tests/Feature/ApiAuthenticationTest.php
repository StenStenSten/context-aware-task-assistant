<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ApiAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_login_returns_token(): void
    {
        $user = User::factory()->create([
            'email' => 'api@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'password123',
        ])->assertOk()->assertJsonStructure(['user', 'token']);
    }

    public function test_api_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'api@example.com',
            'password' => 'password123',
        ]);

        $this->postJson('/api/login', [
            'email' => 'api@example.com',
            'password' => 'nope',
        ])->assertUnprocessable();
    }

    public function test_protected_api_routes_require_token(): void
    {
        $this->getJson('/api/tasks')->assertUnauthorized();
    }

    public function test_google_api_login_rejects_password_account_takeover(): void
    {
        User::factory()->create([
            'email' => 'owner@example.com',
            'password' => 'password123',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
                'aud' => 'test-android-client',
                'email' => 'owner@example.com',
                'sub' => 'google-api-1',
                'email_verified' => 'true',
                'name' => 'Owner',
            ], 200),
        ]);

        $this->postJson('/api/login/google', [
            'id_token' => 'fake-id-token',
        ])->assertStatus(409);

        $this->assertDatabaseMissing('users', ['google_id' => 'google-api-1']);
    }
}
