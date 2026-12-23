<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AuthTurnstileValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.turnstile.secret_key' => '0x4AAAAAA_test_secret_key',
            'services.turnstile.fail_open' => false,
        ]);
    }

    public function test_login_rejects_missing_turnstile_token_with_422(): void
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_login_rejects_invalid_turnstile_token_with_422(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
            'cf-turnstile-response' => 'invalid_mock_turnstile_token',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_login_accepts_valid_turnstile_token_and_aliases(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $user = User::factory()->create([
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        // Test with cf_turnstile_response alias
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
            'cf_turnstile_response' => 'valid_mock_token_alias',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_register_rejects_missing_turnstile_token_with_422(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_register_rejects_invalid_turnstile_token_with_422(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $response = $this->postJson('/register', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'cf-turnstile-response' => 'invalid_token_123',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_register_succeeds_with_valid_turnstile_token(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => true,
            ], 200),
        ]);

        $response = $this->post('/register', [
            'name' => 'John Doe',
            'email' => 'johndoe@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'turnstile_token' => 'valid_token_321',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'johndoe@example.com',
        ]);
        $response->assertRedirect(route('login'));
    }

    public function test_forgot_password_rejects_missing_turnstile_token_with_422(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_forgot_password_rejects_invalid_turnstile_token_with_422(): void
    {
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $user = User::factory()->create();

        $response = $this->postJson('/forgot-password', [
            'email' => $user->email,
            'cf-turnstile-response' => 'fake_token',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }

    public function test_reset_password_rejects_missing_turnstile_token_with_422(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/reset-password', [
            'token' => 'dummy-reset-token',
            'email' => $user->email,
            'password' => 'NewPassword123!',
            'password_confirmation' => 'NewPassword123!',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['cf-turnstile-response']);
    }
}
