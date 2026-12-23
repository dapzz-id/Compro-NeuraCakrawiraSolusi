<?php

namespace Tests\Unit;

use App\Rules\TurnstileRule;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TurnstileRuleTest extends TestCase
{
    public function test_turnstile_rule_passes_when_cloudflare_returns_success(): void
    {
        config([
            'services.turnstile.secret_key' => '0x4AAAAAA_test_secret',
            'services.turnstile.fail_open' => false,
        ]);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true], 200),
        ]);

        $rule = new TurnstileRule();
        $failed = false;

        $rule->validate('cf-turnstile-response', 'valid_token_123', function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }

    public function test_turnstile_rule_fails_when_cloudflare_returns_error(): void
    {
        config([
            'services.turnstile.secret_key' => '0x4AAAAAA_test_secret',
            'services.turnstile.fail_open' => false,
        ]);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response([
                'success' => false,
                'error-codes' => ['invalid-input-response'],
            ], 200),
        ]);

        $rule = new TurnstileRule();
        $errorMessage = null;

        $rule->validate('cf-turnstile-response', 'invalid_token_xyz', function ($message) use (&$errorMessage) {
            $errorMessage = $message;
        });

        $this->assertNotNull($errorMessage);
    }

    public function test_turnstile_rule_fail_open_allows_request_on_network_timeout(): void
    {
        config([
            'services.turnstile.secret_key' => '0x4AAAAAA_test_secret',
            'services.turnstile.fail_open' => true,
        ]);

        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => function () {
                throw new \Illuminate\Http\Client\ConnectionException('Connection timed out');
            },
        ]);

        $rule = new TurnstileRule();
        $failed = false;

        $rule->validate('cf-turnstile-response', 'token_during_outage', function () use (&$failed) {
            $failed = true;
        });

        $this->assertFalse($failed);
    }
}
