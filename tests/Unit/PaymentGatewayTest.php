<?php

namespace Tests\Unit;

use App\Models\Transaction;
use App\Models\User;
use App\Services\Payment\Drivers\DuitkuGateway;
use App\Services\Payment\Drivers\FluxpayGateway;
use App\Services\Payment\Drivers\MidtransGateway;
use App\Services\Payment\PaymentGatewayManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PaymentGatewayTest extends TestCase
{
    public function test_duitku_signature_verification_succeeds_with_valid_md5(): void
    {
        $config = [
            'merchant_code' => 'D12345',
            'api_key' => 'secret_key_123',
            'env' => 'sandbox',
        ];

        $gateway = new DuitkuGateway($config);

        $orderId = 'ORDER-TEST-001';
        $amount = '100000';
        $validSignature = md5('D12345' . $amount . $orderId . 'secret_key_123');

        $request = Request::create('/api/payment/webhook/duitku', 'POST', [
            'merchantCode' => 'D12345',
            'amount' => $amount,
            'merchantOrderId' => $orderId,
            'signature' => $validSignature,
            'resultCode' => '00',
        ]);

        $this->assertTrue($gateway->verifySignature($request));

        $payload = $gateway->parseWebhook($request);
        $this->assertEquals('duitku', $payload->gateway);
        $this->assertEquals($orderId, $payload->orderId);
        $this->assertTrue($payload->isPaid());
    }

    public function test_duitku_signature_verification_fails_with_tampered_amount(): void
    {
        $config = [
            'merchant_code' => 'D12345',
            'api_key' => 'secret_key_123',
        ];

        $gateway = new DuitkuGateway($config);

        $orderId = 'ORDER-TEST-001';
        $validSignature = md5('D12345' . '100000' . $orderId . 'secret_key_123');

        // Tampered amount in request
        $request = Request::create('/api/payment/webhook/duitku', 'POST', [
            'merchantCode' => 'D12345',
            'amount' => '50000',
            'merchantOrderId' => $orderId,
            'signature' => $validSignature,
        ]);

        $this->assertFalse($gateway->verifySignature($request));
    }

    public function test_midtrans_signature_verification_succeeds_with_valid_sha512(): void
    {
        $config = [
            'server_key' => 'midtrans_server_secret',
            'is_production' => false,
        ];

        $gateway = new MidtransGateway($config);

        $orderId = 'NCS-TEST-999';
        $statusCode = '200';
        $grossAmount = '250000.00';
        $validSignature = hash('sha512', $orderId . $statusCode . $grossAmount . 'midtrans_server_secret');

        $request = Request::create('/api/payment/webhook/midtrans', 'POST', [
            'order_id' => $orderId,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $validSignature,
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'transaction_id' => 'mid-txn-12345',
        ]);

        $this->assertTrue($gateway->verifySignature($request));

        $payload = $gateway->parseWebhook($request);
        $this->assertEquals('midtrans', $payload->gateway);
        $this->assertEquals($orderId, $payload->orderId);
        $this->assertTrue($payload->isPaid());
        $this->assertEquals('bank_transfer', $payload->paymentType);
    }

    public function test_payment_gateway_manager_resolves_configured_driver(): void
    {
        $manager = new PaymentGatewayManager('duitku');
        $this->assertEquals('duitku', $manager->getDefaultDriver());
        $this->assertInstanceOf(DuitkuGateway::class, $manager->driver());

        $midtrans = $manager->driver('midtrans');
        $this->assertInstanceOf(MidtransGateway::class, $midtrans);

        $fluxpay = $manager->driver('fluxpay');
        $this->assertInstanceOf(FluxpayGateway::class, $fluxpay);
        $this->assertEquals('fluxpay', $fluxpay->getGatewayName());

        $flupayAlias = $manager->driver('flupay');
        $this->assertInstanceOf(FluxpayGateway::class, $flupayAlias);
        $this->assertEquals('fluxpay', $flupayAlias->getGatewayName());
    }

    public function test_fluxpay_create_transaction_uses_payment_links_endpoint_with_required_headers(): void
    {
        Http::fake([
            'https://api.fluxpay.id/v1/payment-links' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX261213LINK123',
                    'reference_id' => 'NCS-FLUX-001',
                    'type' => 'payment_link',
                    'status' => 'pending',
                    'amount' => 150000,
                    'checkout_url' => 'https://fluxpay.id/pay/Ab3dE5fG7h',
                ],
                'request_id' => 'req_test_001',
            ], 201),
        ]);

        $gateway = new FluxpayGateway([
            'project_slug' => 'toko-anda',
            'api_key' => 'fp_live_test_key_123456',
            'base_url' => 'https://api.fluxpay.id/v1',
            'return_url' => 'https://example.test/client/transactions',
        ]);

        $user = new User([
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.com',
            'phone' => '+6281298765432',
        ]);

        $transaction = new Transaction([
            'order_id' => 'NCS-FLUX-001',
            'type' => 'purchase',
            'final_amount' => 150000,
        ]);
        $transaction->setRelation('user', $user);

        $response = $gateway->createTransaction($transaction);

        $this->assertEquals('fluxpay', $response->gateway);
        $this->assertEquals('NCS-FLUX-001', $response->orderId);
        $this->assertEquals('FPX261213LINK123', $response->token);
        $this->assertEquals('https://fluxpay.id/pay/Ab3dE5fG7h', $response->paymentUrl);

        Http::assertSent(function ($request) {
            $idempotencyKey = $request->header('Idempotency-Key')[0] ?? '';

            return $request->url() === 'https://api.fluxpay.id/v1/payment-links'
                && $request->hasHeader('X-Project-Slug', 'toko-anda')
                && $request->hasHeader('Authorization', 'Bearer fp_live_test_key_123456')
                && strlen($idempotencyKey) >= 8
                && strlen($idempotencyKey) <= 64
                && $request['reference_id'] === 'NCS-FLUX-001'
                && $request['amount'] === 150000
                && $request['customer']['name'] === 'Andi Wijaya'
                && $request['customer']['email'] === 'andi@example.com'
                && $request['customer']['phone'] === '081298765432'
                && $request['return_url'] === 'https://example.test/client/transactions';
        });
    }

    public function test_fluxpay_create_transaction_supports_direct_qris_and_va_charges(): void
    {
        Http::fake([
            'https://api.fluxpay.id/v1/charges/qris' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX261213QRIS001',
                    'reference_id' => 'NCS-QRIS-001',
                    'type' => 'qris',
                    'status' => 'pending',
                    'amount' => 100000,
                    'payment' => ['qr_string' => '00020101021226...'],
                ],
            ], 201),
            'https://api.fluxpay.id/v1/charges/va' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX261213VA001',
                    'reference_id' => 'NCS-VA-001',
                    'type' => 'va',
                    'status' => 'pending',
                    'amount' => 250000,
                    'payment' => ['bank' => 'bri', 'bank_name' => 'BRI', 'va_number' => '8255600000471577'],
                ],
            ], 201),
        ]);

        $gateway = new FluxpayGateway([
            'project_slug' => 'toko-anda',
            'api_key' => 'fp_live_test_key_123456',
            'base_url' => 'https://api.fluxpay.id/v1',
        ]);

        $user = new User(['name' => 'Rina', 'email' => 'rina@example.com']);

        $qrisTx = new Transaction(['order_id' => 'NCS-QRIS-001', 'type' => 'purchase', 'final_amount' => 100000]);
        $qrisTx->setRelation('user', $user);
        $qrisResp = $gateway->createTransaction($qrisTx, ['charge_type' => 'qris']);

        $this->assertEquals('FPX261213QRIS001', $qrisResp->token);
        $this->assertEquals('00020101021226...', $qrisResp->rawResponse['data']['payment']['qr_string']);

        $vaTx = new Transaction(['order_id' => 'NCS-VA-001', 'type' => 'purchase', 'final_amount' => 250000]);
        $vaTx->setRelation('user', $user);
        $vaResp = $gateway->createTransaction($vaTx, ['charge_type' => 'va', 'bank' => 'bri']);

        $this->assertEquals('FPX261213VA001', $vaResp->token);
        $this->assertEquals('8255600000471577', $vaResp->rawResponse['data']['payment']['va_number']);

        Http::assertSent(fn ($request) => $request->url() === 'https://api.fluxpay.id/v1/charges/qris');
        Http::assertSent(fn ($request) => $request->url() === 'https://api.fluxpay.id/v1/charges/va' && $request['bank'] === 'bri');
    }

    public function test_fluxpay_signature_verification_and_webhook_parsing(): void
    {
        $apiKey = 'fp_live_webhook_secret_key';
        $gateway = new FluxpayGateway([
            'project_slug' => 'toko-anda',
            'api_key' => $apiKey,
            'webhook_tolerance' => 300,
        ]);

        $timestamp = (string) time();
        $payload = [
            'id' => 'evt_9f2c1a7b3d4e5f60718293a4',
            'event' => 'transaction.paid',
            'project' => 'toko-anda',
            'created_at' => '2026-12-13T15:31:04+07:00',
            'data' => [
                'id' => 'FPX261213Q7M2K9WXA4BC',
                'reference_id' => 'NCS-FLUX-PAID-001',
                'type' => 'qris',
                'method' => 'qris',
                'status' => 'paid',
                'amount' => 100000,
            ],
        ];
        $rawBody = json_encode($payload);
        $validSig = hash_hmac('sha256', $timestamp . '.' . $rawBody, $apiKey);

        $request = Request::create('/api/payment/webhook/fluxpay', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_FLUXPAY_EVENT' => 'transaction.paid',
            'HTTP_X_FLUXPAY_EVENT_ID' => 'evt_9f2c1a7b3d4e5f60718293a4',
            'HTTP_X_FLUXPAY_TIMESTAMP' => $timestamp,
            'HTTP_X_FLUXPAY_SIGNATURE' => $validSig,
        ], $rawBody);

        $this->assertTrue($gateway->verifySignature($request));

        $dto = $gateway->parseWebhook($request);
        $this->assertEquals('fluxpay', $dto->gateway);
        $this->assertEquals('NCS-FLUX-PAID-001', $dto->orderId);
        $this->assertTrue($dto->isPaid());
        $this->assertEquals(100000.0, $dto->amount);
        $this->assertEquals('qris', $dto->paymentType);
        $this->assertEquals('evt_9f2c1a7b3d4e5f60718293a4', $dto->reference);

        // Tampered body must fail verification
        $tamperedBody = json_encode(array_merge($payload, ['data' => array_merge($payload['data'], ['amount' => 1])]));
        $tamperedReq = Request::create('/api/payment/webhook/fluxpay', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_FLUXPAY_TIMESTAMP' => $timestamp,
            'HTTP_X_FLUXPAY_SIGNATURE' => $validSig,
        ], $tamperedBody);
        $this->assertFalse($gateway->verifySignature($tamperedReq));

        // Stale timestamp (> 300s) must fail verification
        $staleTs = (string) (time() - 301);
        $staleSig = hash_hmac('sha256', $staleTs . '.' . $rawBody, $apiKey);
        $staleReq = Request::create('/api/payment/webhook/fluxpay', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_FLUXPAY_TIMESTAMP' => $staleTs,
            'HTTP_X_FLUXPAY_SIGNATURE' => $staleSig,
        ], $rawBody);
        $this->assertFalse($gateway->verifySignature($staleReq));

        // Non-paid events map accurately
        foreach ([
            'transaction.expired' => 'expired',
            'transaction.cancelled' => 'cancelled',
            'transaction.failed' => 'failed',
        ] as $eventName => $expectedStatus) {
            $evtBody = json_encode([
                'id' => 'evt_' . $expectedStatus,
                'event' => $eventName,
                'data' => [
                    'reference_id' => 'NCS-FLUX-EVT',
                    'status' => $expectedStatus,
                    'amount' => 50000,
                ],
            ]);
            $evtReq = Request::create('/api/payment/webhook/fluxpay', 'POST', [], [], [], [
                'CONTENT_TYPE' => 'application/json',
            ], $evtBody);
            $parsed = $gateway->parseWebhook($evtReq);
            $this->assertEquals($expectedStatus, $parsed->status);
            $this->assertTrue($parsed->isFailed());
        }
    }

    public function test_fluxpay_production_throws_exception_on_api_error_and_defaults_https_cancel_url(): void
    {
        URL::forceRootUrl('https://example.test');

        try {
            Http::fake([
                'https://api.fluxpay.id/v1/payment-links' => Http::sequence()
                    ->push([
                        'success' => true,
                        'data' => [
                            'id' => 'FPX_OK_CANCEL',
                            'reference_id' => 'NCS-CANCEL-001',
                            'status' => 'pending',
                            'checkout_url' => 'https://fluxpay.id/pay/OkCancel1',
                        ],
                    ], 201)
                    ->push([
                        'success' => false,
                        'error' => [
                            'code' => 'amount_not_supported',
                            'message' => 'Nominal di luar batas metode pembayaran.',
                        ],
                    ], 422),
            ]);

            $gateway = new FluxpayGateway([
                'project_slug' => 'toko-anda',
                'api_key' => 'fp_live_prod_secret',
                'base_url' => 'https://api.fluxpay.id/v1',
                'is_production' => true,
            ]);

            $user = new User(['name' => 'Budi', 'email' => 'budi@example.com']);
            $okTx = new Transaction(['order_id' => 'NCS-CANCEL-001', 'type' => 'purchase', 'final_amount' => 50000]);
            $okTx->setRelation('user', $user);

            $resp = $gateway->createTransaction($okTx);
            $this->assertEquals('https://fluxpay.id/pay/OkCancel1', $resp->paymentUrl);

            Http::assertSent(fn ($request) => $request['cancel_url'] === 'https://example.test/client/transactions');

            $badTx = new Transaction(['order_id' => 'NCS-BAD-AMOUNT', 'type' => 'purchase', 'final_amount' => 1]);
            $badTx->setRelation('user', $user);

            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage('FluxPay: Nominal di luar batas metode pembayaran.');
            $gateway->createTransaction($badTx);
        } finally {
            URL::forceRootUrl(null);
        }
    }
}
