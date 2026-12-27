<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['jwt.secret' => str_repeat('test-secret-', 4)]);
    }

    public function test_registration_always_creates_a_regular_user_and_returns_a_jwt(): void
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Flip User',
            'email' => 'flip@example.test',
            'password' => 'strong-password',
            'role' => 'admin',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.role', 'user')
            ->assertJsonPath('token_type', 'Bearer');

        $this->assertDatabaseHas('users', [
            'email' => 'flip@example.test',
            'role' => 'user',
        ]);
        $this->assertNotEmpty($response->json('token'));
    }

    public function test_authenticated_user_can_read_own_profile(): void
    {
        $user = User::factory()->create();
        $token = \Firebase\JWT\JWT::encode([
            'iss' => config('app.url'),
            'sub' => $user->id,
            'iat' => time(),
            'exp' => time() + 3600,
        ], config('jwt.secret'), 'HS256');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_token_without_expiration_claim_is_rejected(): void
    {
        $user = User::factory()->create();
        $token = \Firebase\JWT\JWT::encode([
            'iss' => config('app.url'),
            'sub' => $user->id,
            'iat' => time(),
        ], config('jwt.secret'), 'HS256');

        $this->withToken($token)
            ->getJson('/api/auth/me')
            ->assertUnauthorized();
    }
}
