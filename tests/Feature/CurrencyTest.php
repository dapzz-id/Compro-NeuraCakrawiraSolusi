<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\ServicePlan;
use App\Models\Service;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CurrencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_currency_conversion()
    {
        // Mock the API response
        Http::fake([
            'https://api.exchangerate-api.com/v4/latest/USD' => Http::response([
                'rates' => [
                    'IDR' => 16000,
                ],
            ], 200),
        ]);

        Cache::forget('usd_to_idr_rate');

        $service = Service::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'name' => 'Test Service',
            'description' => 'Test Description',
        ]);

        $plan = ServicePlan::create([
            'id' => \Illuminate\Support\Str::uuid(),
            'service_id' => $service->id,
            'name' => 'Test Plan',
            'price' => 10,
            'duration_months' => 1,
            'currency' => 'USD',
        ]);

        $this->assertEquals(160000, $plan->price_in_idr);
    }
}
