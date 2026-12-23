<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Services\AffiliateService;
use Illuminate\Support\Facades\Http;
use Illuminate\Foundation\Testing\RefreshDatabase;

class IrisTest extends TestCase
{
    use RefreshDatabase;

    public function test_iris_withdrawal_api_call()
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/iris/api/v1/payouts' => Http::response([
                'payouts' => [
                    [
                        'status' => 'queued',
                        'reference_no' => '12345',
                    ]
                ]
            ], 200),
        ]);

        $user = User::factory()->create();

        app(\App\Services\LedgerService::class)->record($user, 'commission', 1000000, 'Initial Balance');

        $affiliateService = app(AffiliateService::class);

        $result = $affiliateService->withdrawCommission($user, [
            'amount' => 500000,
            'bank_name' => 'bca',
            'account_number' => '12345678',
            'account_name' => 'Test User',
        ]);

        $this->assertTrue($result);
        
        Http::assertSent(function ($request) {
            return $request->url() === 'https://app.sandbox.midtrans.com/iris/api/v1/payouts' &&
                   $request['payouts'][0]['amount'] === '485000'; // 500k - 2% (10k) - 5000 = 485000
        });
    }
}
