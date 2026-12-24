<?php

namespace Tests\Feature;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResponseDTO;
use App\Models\AkunService;
use App\Models\CustomTransaction;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Models\UserSubscription;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CustomTransactionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payment.default' => 'duitku',
            'payment.drivers.duitku.merchant_code' => 'DTEST',
            'payment.drivers.duitku.api_key' => 'test_api_key',
        ]);
    }

    public function test_non_superadmin_cannot_access_admin_custom_transactions(): void
    {
        $client = User::factory()->create([
            'role' => 'client',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($client)
            ->get(route('admin.custom-transactions.index'))
            ->assertStatus(403);

        $this->actingAs($client)
            ->post(route('admin.custom-transactions.store'), [
                'title' => 'Unauthorized',
                'category' => 'service',
                'amount' => 50000,
            ])
            ->assertStatus(403);
    }

    public function test_superadmin_can_create_itemized_custom_transaction_update_toggle_and_delete(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);

        $response = $this->actingAs($admin)->post(route('admin.custom-transactions.store'), [
            'title' => 'Jasa Setup Server & Audit Keamanan',
            'category' => 'service',
            'description' => 'Instalasi hardening server dan audit firewall.',
            'pricing_mode' => 'items',
            'line_items' => [
                ['name' => 'Setup Server', 'qty' => 2, 'price' => 150000],
                ['name' => 'Audit Keamanan', 'qty' => 1, 'price' => 200000],
            ],
            'include_ppn' => '1',
            'requires_login' => '0',
            'allow_credit_balance' => '1',
            'collect_customer_notes' => '1',
            'max_uses' => 3,
            'code' => 'JASA-AUDIT-01',
        ]);

        $customTx = CustomTransaction::where('code', 'JASA-AUDIT-01')->first();
        $this->assertNotNull($customTx);
        $response->assertRedirect(route('admin.custom-transactions.show', $customTx));

        $this->assertEquals(500000.00, (float) $customTx->amount);
        $this->assertEquals(55000.00, $customTx->ppnAmount());
        $this->assertEquals(555000.00, $customTx->totalAmount());
        $this->assertFalse($customTx->requires_login);
        $this->assertTrue($customTx->include_ppn);
        $this->assertCount(2, $customTx->line_items);

        // Detail page renders
        $this->actingAs($admin)
            ->get(route('admin.custom-transactions.show', $customTx))
            ->assertStatus(200)
            ->assertSee('Jasa Setup Server & Audit Keamanan')
            ->assertSee('JASA-AUDIT-01');

        // Update to direct amount & login required
        $this->actingAs($admin)
            ->patch(route('admin.custom-transactions.update', $customTx), [
                'title' => 'Jasa Setup Server Updated',
                'category' => 'development',
                'pricing_mode' => 'direct',
                'amount' => 750000,
                'requires_login' => '1',
                'is_active' => '1',
                'max_uses' => 5,
                'code' => 'JASA-AUDIT-01',
            ])
            ->assertRedirect();

        $customTx->refresh();
        $this->assertEquals('Jasa Setup Server Updated', $customTx->title);
        $this->assertEquals(750000.00, (float) $customTx->amount);
        $this->assertNull($customTx->line_items);
        $this->assertTrue($customTx->requires_login);
        $this->assertFalse($customTx->include_ppn);

        // Toggle active status
        $this->actingAs($admin)
            ->post(route('admin.custom-transactions.toggle', $customTx))
            ->assertRedirect();
        $this->assertFalse($customTx->fresh()->is_active);

        // Create a linked Transaction to verify deleting CustomTransaction preserves financial record
        $tx = Transaction::create([
            'order_id' => 'CST-KEEP-001',
            'user_id' => $admin->id,
            'type' => 'custom',
            'custom_transaction_id' => $customTx->id,
            'public_access_token' => 'tok_keep_001',
            'subtotal' => 750000,
            'ppn' => 0,
            'total' => 750000,
            'credit_used' => 0,
            'final_amount' => 750000,
            'status' => 'paid',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.custom-transactions.destroy', $customTx))
            ->assertRedirect(route('admin.custom-transactions.index'));

        $this->assertDatabaseMissing('custom_transactions', ['id' => $customTx->id]);
        $this->assertDatabaseHas('transactions', [
            'id' => $tx->id,
            'custom_transaction_id' => null,
            'status' => 'paid',
        ]);
    }

    public function test_assigning_client_sends_notification_and_displays_bill_on_client_transactions(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);
        $client = User::factory()->create([
            'role' => 'client',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)->post(route('admin.custom-transactions.store'), [
            'title' => 'Tagihan Maintenance Bulanan',
            'category' => 'maintenance',
            'pricing_mode' => 'direct',
            'amount' => 350000,
            'requires_login' => '1',
            'assigned_user_id' => $client->id,
            'code' => 'MAINT-CLIENT-01',
        ])->assertRedirect();

        $this->assertDatabaseHas('notifications', [
            'user_id' => $client->id,
            'title' => __('Tagihan Pembayaran Baru'),
            'type' => 'info',
        ]);

        $this->actingAs($client)
            ->get(route('client.transactions.index'))
            ->assertStatus(200)
            ->assertSee('Tagihan Maintenance Bulanan')
            ->assertSee('MAINT-CLIENT-01');
    }

    public function test_guest_can_pay_public_custom_transaction_and_webhook_fulfills_idempotently(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);

        $customTx = CustomTransaction::create([
            'code' => 'PUB-JASA-001',
            'created_by' => $admin->id,
            'title' => 'Konsultasi Arsitektur Cloud',
            'category' => 'consultation',
            'description' => 'Sesi konsultasi arsitektur 2 jam',
            'amount' => 250000,
            'include_ppn' => true,
            'requires_login' => false,
            'allow_credit_balance' => true,
            'collect_customer_notes' => true,
            'max_uses' => 1,
            'is_active' => true,
        ]);

        $mockGateway = $this->createMock(PaymentGatewayInterface::class);
        $mockGateway->method('getGatewayName')->willReturn('duitku');
        $mockGateway->expects($this->once())
            ->method('createTransaction')
            ->willReturnCallback(function (Transaction $tx) {
                return new PaymentResponseDTO(
                    gateway: 'duitku',
                    orderId: $tx->order_id,
                    token: 'REF-' . $tx->order_id,
                    paymentUrl: 'https://sandbox.duitku.test/pay/' . $tx->order_id,
                    rawResponse: []
                );
            });
        $this->app->instance(PaymentGatewayInterface::class, $mockGateway);

        // 1. Guest views public payment page
        $this->get(route('custom-payment.show', 'PUB-JASA-001'))
            ->assertStatus(200)
            ->assertSee('Konsultasi Arsitektur Cloud')
            ->assertSee('277.500');

        // 2. Guest submits payment form
        $postResp = $this->post(route('custom-payment.process', 'PUB-JASA-001'), [
            'customer_name' => 'Budi Tamu',
            'customer_email' => 'budi.tamu@example.com',
            'customer_phone' => '081234567890',
            'customer_notes' => 'Jadwal hari Jumat pukul 14:00',
        ]);

        $transaction = Transaction::where('custom_transaction_id', $customTx->id)->first();
        $this->assertNotNull($transaction);
        $this->assertNull($transaction->user_id);
        $this->assertEquals('custom', $transaction->type);
        $this->assertEquals('pending', $transaction->status);
        $this->assertEquals(250000.00, (float) $transaction->subtotal);
        $this->assertEquals(27500.00, (float) $transaction->ppn);
        $this->assertEquals(277500.00, (float) $transaction->total);
        $this->assertEquals(277500.00, (float) $transaction->final_amount);
        $this->assertEquals('081234567890', $transaction->customer_phone);

        // Customer phone encrypted at rest in raw DB
        $rawTx = DB::table('transactions')->where('id', $transaction->id)->first();
        $this->assertNotEquals('081234567890', $rawTx->customer_phone);

        $this->assertDatabaseHas('transaction_items', [
            'transaction_id' => $transaction->id,
            'service_id' => null,
            'service_plan_id' => null,
            'custom_name' => 'Konsultasi Arsitektur Cloud',
            'quantity' => 1,
        ]);

        $postResp->assertRedirect(route('custom-payment.checkout', $transaction->public_access_token));

        // 3. Guest views checkout page
        $this->get(route('custom-payment.checkout', $transaction->public_access_token))
            ->assertStatus(200)
            ->assertSee($transaction->order_id)
            ->assertSee('https://sandbox.duitku.test/pay/' . $transaction->order_id, false);

        // 4. Duitku webhook marks paid & fulfills job synchronously
        $amount = (int) $transaction->final_amount;
        $signature = md5('DTEST' . $amount . $transaction->order_id . 'test_api_key');

        $this->postJson('/api/payment/webhook/duitku', [
            'merchantCode' => 'DTEST',
            'amount' => $amount,
            'merchantOrderId' => $transaction->order_id,
            'signature' => $signature,
            'resultCode' => '00',
            'reference' => 'DUITKU-CUSTOM-REF-1',
            'paymentCode' => 'QRIS',
        ])->assertStatus(200);

        $transaction->refresh();
        $customTx->refresh();

        $this->assertEquals('paid', $transaction->status);
        $this->assertNotNull($transaction->user_id);
        $this->assertEquals(1, $customTx->uses_count);
        $this->assertDatabaseHas('users', ['email' => 'budi.tamu@example.com']);
        $this->assertEquals(0, AkunService::count());
        $this->assertEquals(0, UserSubscription::count());

        // Admin received notification
        $this->assertDatabaseHas('notifications', [
            'user_id' => $admin->id,
            'title' => __('Pembayaran Custom Transaksi Diterima'),
        ]);

        // 5. Guest can view receipt after payment
        $this->get(route('custom-payment.receipt', $transaction->public_access_token))
            ->assertStatus(200)
            ->assertSee($transaction->order_id)
            ->assertSee('Konsultasi Arsitektur Cloud');

        // 6. Quota reached (max_uses = 1): second attempt fails
        $this->post(route('custom-payment.process', 'PUB-JASA-001'), [
            'customer_name' => 'Other Guest',
            'customer_email' => 'other@example.com',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertEquals(1, Transaction::where('custom_transaction_id', $customTx->id)->count());
    }

    public function test_login_required_custom_transaction_redirects_guest_to_login_with_intended_url(): void
    {
        $customTx = CustomTransaction::create([
            'code' => 'LOGIN-ONLY-01',
            'title' => 'Pengembangan Modul ERP',
            'category' => 'development',
            'amount' => 1500000,
            'requires_login' => true,
            'is_active' => true,
        ]);

        $response = $this->get(route('custom-payment.show', $customTx->code));
        $response->assertRedirect(route('login'));
        $this->assertEquals(route('custom-payment.show', $customTx->code), session('url.intended'));
    }

    public function test_assigned_user_restriction_and_credit_balance_payment_with_ledger_integrity(): void
    {
        $admin = User::factory()->create(['role' => 'superadmin']);
        $userA = User::factory()->create([
            'role' => 'client',
            'email_verified_at' => now(),
            'credit_balance' => 0,
        ]);
        $userB = User::factory()->create([
            'role' => 'client',
            'email_verified_at' => now(),
        ]);

        $ledgerService = app(LedgerService::class);
        $ledgerService->record($userA, 'credit', 200000, 'Top-up Awal');
        $userA->refresh();

        $customTx = CustomTransaction::create([
            'code' => 'CLIENT-A-INV',
            'created_by' => $admin->id,
            'assigned_user_id' => $userA->id,
            'title' => 'Biaya Integrasi API Khusus',
            'category' => 'development',
            'amount' => 100000,
            'include_ppn' => false,
            'requires_login' => true,
            'allow_credit_balance' => true,
            'max_uses' => 1,
            'is_active' => true,
        ]);

        // User B cannot access or pay User A's assigned bill
        $this->actingAs($userB)
            ->get(route('custom-payment.show', $customTx->code))
            ->assertStatus(200)
            ->assertSee(__('Akses Ditolak'));

        $this->actingAs($userB)
            ->post(route('custom-payment.process', $customTx->code), [])
            ->assertStatus(403);

        // User A pays in full using Credit Balance
        $resp = $this->actingAs($userA)
            ->post(route('custom-payment.process', $customTx->code), [
                'use_credit' => '1',
                'customer_notes' => 'Mohon segera diproses.',
            ]);

        $transaction = Transaction::where('custom_transaction_id', $customTx->id)->first();
        $this->assertNotNull($transaction);
        $this->assertEquals('paid', $transaction->status);
        $this->assertEquals('credit_balance', $transaction->payment_type);
        $this->assertEquals(100000.00, (float) $transaction->credit_used);
        $this->assertEquals(0.00, (float) $transaction->final_amount);

        $resp->assertRedirect(route('custom-payment.checkout', $transaction->public_access_token));

        $userA->refresh();
        $customTx->refresh();
        // Verify single deduction (not double deducted by job!) & intact hash chain
        $this->assertEquals(100000.00, (float) $userA->credit_balance);
        $this->assertEquals(1, $customTx->uses_count);
        $this->assertTrue($ledgerService->verifyChain($userA, 'credit'));

        // User A can view receipt; User B cannot
        $this->actingAs($userA)
            ->get(route('custom-payment.receipt', $transaction->public_access_token))
            ->assertStatus(200);

        $this->actingAs($userB)
            ->get(route('custom-payment.receipt', $transaction->public_access_token))
            ->assertStatus(403);
    }

    public function test_inactive_and_expired_custom_transactions_reject_payment_without_gateway_call(): void
    {
        $mockGateway = $this->createMock(PaymentGatewayInterface::class);
        $mockGateway->expects($this->never())->method('createTransaction');
        $this->app->instance(PaymentGatewayInterface::class, $mockGateway);

        $inactiveTx = CustomTransaction::create([
            'code' => 'INACTIVE-01',
            'title' => 'Jasa Nonaktif',
            'category' => 'service',
            'amount' => 50000,
            'requires_login' => false,
            'is_active' => false,
        ]);

        $expiredTx = CustomTransaction::create([
            'code' => 'EXPIRED-01',
            'title' => 'Jasa Kedaluwarsa',
            'category' => 'service',
            'amount' => 50000,
            'requires_login' => false,
            'is_active' => true,
            'expires_at' => now()->subMinute(),
        ]);

        $this->post(route('custom-payment.process', $inactiveTx->code), [
            'customer_name' => 'Guest',
            'customer_email' => 'guest@example.com',
        ])->assertRedirect()->assertSessionHas('error');

        $this->post(route('custom-payment.process', $expiredTx->code), [
            'customer_name' => 'Guest',
            'customer_email' => 'guest@example.com',
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertEquals(0, Transaction::where('type', 'custom')->count());
    }

    public function test_expires_at_must_be_more_than_three_hours_from_now_and_allows_same_day(): void
    {
        $admin = User::factory()->create([
            'role' => 'superadmin',
            'email_verified_at' => now(),
        ]);

        // <= 3 hours from now is rejected
        $this->actingAs($admin)
            ->post(route('admin.custom-transactions.store'), [
                'title' => 'Tagihan Terlalu Cepat',
                'category' => 'service',
                'pricing_mode' => 'direct',
                'amount' => 50000,
                'expires_at' => now()->addHours(2)->format('Y-m-d\TH:i'),
                'code' => 'TOO-SOON-01',
            ])
            ->assertSessionHasErrors('expires_at');

        $this->assertDatabaseMissing('custom_transactions', ['code' => 'TOO-SOON-01']);

        // > 3 hours from now (same day) is accepted
        $this->actingAs($admin)
            ->post(route('admin.custom-transactions.store'), [
                'title' => 'Tagihan Hari Ini 4 Jam',
                'category' => 'service',
                'pricing_mode' => 'direct',
                'amount' => 50000,
                'expires_at' => now()->addHours(4)->format('Y-m-d\TH:i'),
                'code' => 'SAME-DAY-4H',
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect();

        $this->assertDatabaseHas('custom_transactions', ['code' => 'SAME-DAY-4H']);
    }
}
