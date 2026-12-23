<?php

namespace Tests\Feature;

use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WebhookLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payment.default' => 'duitku',
            'payment.drivers.duitku.merchant_code' => 'DTEST',
            'payment.drivers.duitku.api_key' => 'test_api_key',
            'payment.drivers.midtrans.server_key' => 'midtrans_test_key',
            'payment.drivers.fluxpay.project_slug' => 'toko-anda',
            'payment.drivers.fluxpay.api_key' => 'fp_live_test_secret_key',
            'payment.drivers.fluxpay.base_url' => 'https://api.fluxpay.id/v1',
            'payment.drivers.fluxpay.webhook_tolerance' => 300,
        ]);
    }

    public function test_webhook_rejects_unauthorized_signature(): void
    {
        $response = $this->postJson('/api/payment/webhook/duitku', [
            'merchantCode' => 'DTEST',
            'amount' => 100000,
            'merchantOrderId' => 'NCS-FAKE-001',
            'signature' => 'invalid_signature_hash',
        ]);

        $response->assertStatus(400);
        $response->assertJson(['message' => 'Invalid webhook signature']);
    }

    public function test_valid_duitku_webhook_updates_transaction_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        $orderId = 'NCS-TEST-' . time();
        $amount = 150000;

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => $amount,
            'ppn' => 0,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'pending',
        ]);

        $validSignature = md5('DTEST' . $amount . $orderId . 'test_api_key');

        $response = $this->postJson('/api/payment/webhook/duitku', [
            'merchantCode' => 'DTEST',
            'amount' => $amount,
            'merchantOrderId' => $orderId,
            'signature' => $validSignature,
            'resultCode' => '00',
            'reference' => 'DUITKU-REF-12345',
            'paymentCode' => 'VC',
        ]);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Webhook handled successfully']);

        // Assert database state updated to paid
        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'paid',
            'payment_type' => 'VC',
        ]);

        // Assert webhook log created
        $this->assertDatabaseHas('webhook_logs', [
            'gateway' => 'duitku',
            'order_id' => $orderId,
            'status' => 'processed',
        ]);

        // Assert asynchronous job was dispatched
        Queue::assertPushed(ProcessSuccessfulPaymentJob::class, function ($job) use ($transaction) {
            return $job->transactionId === $transaction->id;
        });
    }

    public function test_duplicate_webhook_is_strictly_idempotent(): void
    {
        Queue::fake();

        $user = User::factory()->create([
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
        ]);

        $orderId = 'NCS-IDEMPOTENT-' . time();
        $amount = 200000;

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => $amount,
            'ppn' => 0,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'paid', // Already paid
        ]);

        WebhookLog::create([
            'gateway' => 'duitku',
            'order_id' => $orderId,
            'event_id' => 'DUITKU-REF-999',
            'status' => 'processed',
            'payload' => [],
        ]);

        $validSignature = md5('DTEST' . $amount . $orderId . 'test_api_key');

        // Retry request from payment gateway
        $response = $this->postJson('/api/payment/webhook/duitku', [
            'merchantCode' => 'DTEST',
            'amount' => $amount,
            'merchantOrderId' => $orderId,
            'signature' => $validSignature,
            'resultCode' => '00',
            'reference' => 'DUITKU-REF-999',
        ]);

        // Must return 200 OK immediately
        $response->assertStatus(200);

        // Must NOT dispatch duplicate job
        Queue::assertNothingPushed();
    }

    public function test_fluxpay_webhook_rejects_invalid_signature_and_stale_timestamp(): void
    {
        $payload = [
            'id' => 'evt_invalid_001',
            'event' => 'transaction.paid',
            'data' => [
                'id' => 'FPX_INVALID_001',
                'reference_id' => 'NCS-FLUX-FAKE',
                'status' => 'paid',
                'amount' => 100000,
            ],
        ];

        // Invalid signature
        $respInvalid = $this->withHeaders([
            'X-FluxPay-Timestamp' => (string) time(),
            'X-FluxPay-Signature' => 'invalid_hmac_signature',
        ])->postJson('/api/payment/webhook/fluxpay', $payload);

        $respInvalid->assertStatus(400);
        $respInvalid->assertJson(['message' => 'Invalid webhook signature']);

        // Stale timestamp (> 300s) even with valid HMAC
        $staleTs = (string) (time() - 301);
        $staleSig = hash_hmac('sha256', $staleTs . '.' . json_encode($payload), 'fp_live_test_secret_key');

        $respStale = $this->withHeaders([
            'X-FluxPay-Timestamp' => $staleTs,
            'X-FluxPay-Signature' => $staleSig,
        ])->postJson('/api/payment/webhook/fluxpay', $payload);

        $respStale->assertStatus(400);
        $respStale->assertJson(['message' => 'Invalid webhook signature']);
    }

    public function test_valid_fluxpay_webhook_updates_transaction_and_dispatches_job(): void
    {
        Queue::fake();

        $user = User::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
        ]);

        $orderId = 'NCS-FLUX-' . time();
        $amount = 175000;

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => $amount,
            'ppn' => 0,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'pending',
            'snap_token' => 'FPX261213Q7M2K9WXA4BC',
        ]);

        $payload = [
            'id' => 'evt_9f2c1a7b3d4e5f60718293a4',
            'event' => 'transaction.paid',
            'project' => 'toko-anda',
            'created_at' => '2026-12-13T15:31:04+07:00',
            'data' => [
                'id' => 'FPX261213Q7M2K9WXA4BC',
                'reference_id' => $orderId,
                'type' => 'qris',
                'method' => 'qris',
                'status' => 'paid',
                'amount' => $amount,
                'customer' => [
                    'email' => 'siti.aminah@example.com',
                    'phone' => '081234567890',
                ],
            ],
        ];

        $ts = (string) time();
        $sig = hash_hmac('sha256', $ts . '.' . json_encode($payload), 'fp_live_test_secret_key');

        $response = $this->withHeaders([
            'X-FluxPay-Event' => 'transaction.paid',
            'X-FluxPay-Event-Id' => 'evt_9f2c1a7b3d4e5f60718293a4',
            'X-FluxPay-Timestamp' => $ts,
            'X-FluxPay-Signature' => $sig,
        ])->postJson('/api/payment/webhook/fluxpay', $payload);

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Webhook handled successfully']);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'paid',
            'payment_type' => 'qris',
        ]);

        $this->assertDatabaseHas('webhook_logs', [
            'gateway' => 'fluxpay',
            'order_id' => $orderId,
            'event_id' => 'evt_9f2c1a7b3d4e5f60718293a4',
            'status' => 'processed',
        ]);

        $webhookLog = WebhookLog::where('gateway', 'fluxpay')->where('order_id', $orderId)->first();
        $this->assertNotNull($webhookLog);
        $this->assertEquals('si********h@example.com', $webhookLog->payload['data']['customer']['email']);
        $this->assertEquals('0812*****890', $webhookLog->payload['data']['customer']['phone']);

        Queue::assertPushed(ProcessSuccessfulPaymentJob::class, function ($job) use ($transaction) {
            return $job->transactionId === $transaction->id;
        });
    }

    public function test_fluxpay_expired_webhook_marks_transaction_expired_without_dispatching_job(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        // 1. Transaction within Neura's 24h window stays pending when FluxPay's 30m link expires
        $recentOrderId = 'NCS-FLUX-EXP-RECENT-' . time();
        $recentTx = Transaction::create([
            'order_id' => $recentOrderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => 100000,
            'ppn' => 0,
            'total' => 100000,
            'credit_used' => 0,
            'final_amount' => 100000,
            'status' => 'pending',
            'snap_token' => 'FPX261213EXPIRED001',
        ]);

        $recentPayload = [
            'id' => 'evt_expired_recent_001',
            'event' => 'transaction.expired',
            'data' => [
                'id' => 'FPX261213EXPIRED001',
                'reference_id' => $recentOrderId,
                'status' => 'expired',
                'amount' => 100000,
            ],
        ];

        $ts = (string) time();
        $recentSig = hash_hmac('sha256', $ts . '.' . json_encode($recentPayload), 'fp_live_test_secret_key');

        $recentResp = $this->withHeaders([
            'X-FluxPay-Event' => 'transaction.expired',
            'X-FluxPay-Event-Id' => 'evt_expired_recent_001',
            'X-FluxPay-Timestamp' => $ts,
            'X-FluxPay-Signature' => $recentSig,
        ])->postJson('/api/payment/webhook/fluxpay', $recentPayload);

        $recentResp->assertStatus(200);
        $this->assertDatabaseHas('transactions', [
            'id' => $recentTx->id,
            'status' => 'pending',
            'snap_token' => null,
        ]);

        // 2. Transaction older than 24h transitions to expired
        $staleOrderId = 'NCS-FLUX-EXP-STALE-' . time();
        $staleTx = Transaction::create([
            'order_id' => $staleOrderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => 100000,
            'ppn' => 0,
            'total' => 100000,
            'credit_used' => 0,
            'final_amount' => 100000,
            'status' => 'pending',
            'snap_token' => 'FPX261213EXPIRED002',
        ]);
        $staleTx->created_at = now()->subHours(25);
        $staleTx->save();

        $stalePayload = [
            'id' => 'evt_expired_stale_002',
            'event' => 'transaction.expired',
            'data' => [
                'id' => 'FPX261213EXPIRED002',
                'reference_id' => $staleOrderId,
                'status' => 'expired',
                'amount' => 100000,
            ],
        ];
        $staleSig = hash_hmac('sha256', $ts . '.' . json_encode($stalePayload), 'fp_live_test_secret_key');

        $staleResp = $this->withHeaders([
            'X-FluxPay-Event' => 'transaction.expired',
            'X-FluxPay-Event-Id' => 'evt_expired_stale_002',
            'X-FluxPay-Timestamp' => $ts,
            'X-FluxPay-Signature' => $staleSig,
        ])->postJson('/api/payment/webhook/fluxpay', $stalePayload);

        $staleResp->assertStatus(200);
        $this->assertDatabaseHas('transactions', [
            'id' => $staleTx->id,
            'status' => 'expired',
        ]);
        Queue::assertNothingPushed();
    }

    public function test_duplicate_fluxpay_webhook_on_alias_route_is_strictly_idempotent(): void
    {
        Queue::fake();

        $user = User::factory()->create();
        $orderId = 'NCS-FLUX-IDEM-' . time();
        $amount = 200000;

        Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => $amount,
            'ppn' => 0,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'paid',
        ]);

        WebhookLog::create([
            'gateway' => 'fluxpay',
            'order_id' => $orderId,
            'event_id' => 'evt_dup_999',
            'status' => 'processed',
            'payload' => [],
        ]);

        $payload = [
            'id' => 'evt_dup_999',
            'event' => 'transaction.paid',
            'data' => [
                'id' => 'FPX_DUP_999',
                'reference_id' => $orderId,
                'status' => 'paid',
                'amount' => $amount,
            ],
        ];

        $ts = (string) time();
        $sig = hash_hmac('sha256', $ts . '.' . json_encode($payload), 'fp_live_test_secret_key');

        $response = $this->withHeaders([
            'X-FluxPay-Event' => 'transaction.paid',
            'X-FluxPay-Event-Id' => 'evt_dup_999',
            'X-FluxPay-Timestamp' => $ts,
            'X-FluxPay-Signature' => $sig,
        ])->postJson('/api/fluxpay/webhook', $payload);

        $response->assertStatus(200);
        Queue::assertNothingPushed();
    }

    public function test_fluxpay_return_url_verifies_status_server_to_server_before_marking_paid(): void
    {
        Queue::fake();

        config(['payment.default' => 'fluxpay']);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $orderId = 'NCS-FLUX-RET-' . time();
        $amount = 120000;

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => $amount,
            'ppn' => 0,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'pending',
            'snap_token' => 'FPX261213RET001',
        ]);

        Http::fake([
            'https://api.fluxpay.id/v1/transactions/FPX261213RET001' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX261213RET001',
                    'reference_id' => $orderId,
                    'type' => 'va',
                    'method' => 'va_bri',
                    'status' => 'paid',
                    'amount' => $amount,
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->get('/client/transactions?trx_id=FPX261213RET001&reference_id=' . $orderId);

        $response->assertStatus(200);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'paid',
            'payment_type' => 'va_bri',
        ]);

        $this->assertDatabaseHas('webhook_logs', [
            'gateway' => 'fluxpay',
            'order_id' => $orderId,
            'event_id' => 'FPX261213RET001',
            'status' => 'processed',
        ]);

        Queue::assertPushed(ProcessSuccessfulPaymentJob::class, function ($job) use ($transaction) {
            return $job->transactionId === $transaction->id;
        });
    }

    public function test_fluxpay_repay_regenerates_fresh_payment_link_when_previous_link_expired(): void
    {
        config(['payment.default' => 'fluxpay']);

        $user = User::factory()->create([
            'email_verified_at' => now(),
        ]);
        $orderId = 'NCS-FLUX-REPAY-' . time();
        $amount = 166500;

        $transaction = Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => 150000,
            'ppn' => 16500,
            'total' => $amount,
            'credit_used' => 0,
            'final_amount' => $amount,
            'status' => 'pending',
            'snap_token' => 'FPX_OLD_EXPIRED',
        ]);

        Http::fake([
            'https://api.fluxpay.id/v1/transactions/FPX_OLD_EXPIRED' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX_OLD_EXPIRED',
                    'reference_id' => $orderId,
                    'status' => 'expired',
                    'checkout_url' => 'https://fluxpay.id/pay/OldExpiredLink',
                ],
            ], 200),
            'https://api.fluxpay.id/v1/payment-links' => Http::response([
                'success' => true,
                'data' => [
                    'id' => 'FPX_NEW_LINK',
                    'reference_id' => $orderId,
                    'status' => 'pending',
                    'checkout_url' => 'https://fluxpay.id/pay/NewLink123',
                ],
            ], 201),
        ]);

        $response = $this->actingAs($user)->get(route('client.checkout.repay', $transaction));

        $response->assertStatus(200);
        $response->assertSee('https://fluxpay.id/pay/NewLink123', false);

        $this->assertDatabaseHas('transactions', [
            'id' => $transaction->id,
            'status' => 'pending',
            'snap_token' => 'FPX_NEW_LINK',
        ]);

        Http::assertSent(function ($request) use ($orderId) {
            if ($request->url() !== 'https://api.fluxpay.id/v1/payment-links') {
                return false;
            }

            $idempotencyKey = $request->header('Idempotency-Key')[0] ?? '';

            return $request['reference_id'] === $orderId
                && $idempotencyKey !== $orderId
                && str_starts_with($idempotencyKey, substr($orderId, 0, 48) . '-r');
        });
    }
}
