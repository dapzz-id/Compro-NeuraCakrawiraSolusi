<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class TurnstileFrontendWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_turnstile_widget_blade_component_renders_correctly(): void
    {
        config(['services.turnstile.site_key' => '0x4AAAAAAATestKeyMock123']);

        $rendered = Blade::render('<x-turnstile-widget action="checkout" />');

        $this->assertStringContainsString('name="cf-turnstile-response"', $rendered);
        $this->assertStringContainsString('name="cf_turnstile_response"', $rendered);
        $this->assertStringContainsString('challenges.cloudflare.com/turnstile/v0/api.js', $rendered);
        $this->assertStringContainsString('0x4AAAAAAATestKeyMock123', $rendered);
        $this->assertStringContainsString('animate-spin', $rendered);
    }

    public function test_turnstile_widget_handles_empty_site_key_gracefully_in_local_environment(): void
    {
        config(['services.turnstile.site_key' => null]);

        $rendered = Blade::render('<x-turnstile-widget action="topup" />');

        $this->assertStringContainsString('name="cf-turnstile-response"', $rendered);
        $this->assertStringContainsString('value="local-dev-bypass-token"', $rendered);
        $this->assertStringContainsString('Cloudflare Turnstile (Local Sandbox / Dev Mode)', $rendered);
    }

    public function test_topup_balance_view_contains_turnstile_widget(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('client.balance.index'));

        $response->assertStatus(200);
        $response->assertSee('cf-turnstile-response');
        $response->assertSee('topup-submit-btn');
    }

    public function test_cart_checkout_view_contains_turnstile_widget(): void
    {
        $user = User::factory()->create([
            'address' => 'Jl. Kebon Jeruk No. 10',
            'nik' => '3171012345678901',
        ]);

        $service = Service::create([
            'name' => 'Cloud Hosting',
            'slug' => 'cloud-hosting',
            'description' => 'Reliable cloud servers',
            'category' => 'cloud',
            'is_active' => true,
        ]);

        $plan = ServicePlan::create([
            'service_id' => $service->id,
            'name' => 'Pro Plan',
            'price' => 100000,
            'duration_months' => 1,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
        ]);

        $response = $this->actingAs($user)->get(route('client.cart.index'));

        $response->assertStatus(200);
        $response->assertSee('cf-turnstile-response');
        $response->assertSee('checkout-submit-btn');
    }
}
