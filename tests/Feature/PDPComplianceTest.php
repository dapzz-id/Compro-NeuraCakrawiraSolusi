<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Models\WebhookLog;
use App\Services\LedgerService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PDPComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_sensitive_user_pii_is_encrypted_at_rest_in_database(): void
    {
        $user = User::factory()->create([
            'phone' => '08123456789',
            'address' => 'Jl. Sudirman No. 45 Jakarta Pusat',
            'nik' => '3171012345678901',
        ]);

        // Access via Eloquent decrypts gracefully
        $this->assertEquals('08123456789', $user->phone);
        $this->assertEquals('Jl. Sudirman No. 45 Jakarta Pusat', $user->address);
        $this->assertEquals('3171012345678901', $user->nik);

        // Direct raw database query verifies it is NOT plaintext in storage (ciphertext starts with base64/payload)
        $rawUser = DB::table('users')->where('id', $user->id)->first();
        $this->assertNotEquals('08123456789', $rawUser->phone);
        $this->assertNotEquals('Jl. Sudirman No. 45 Jakarta Pusat', $rawUser->address);
        $this->assertNotEquals('3171012345678901', $rawUser->nik);
    }

    public function test_user_anonymization_erases_pii_while_preserving_ledger_cryptographic_integrity(): void
    {
        $user = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@example.com',
            'phone' => '081298765432',
            'address' => 'Jl. Thamrin No. 10 Jakarta',
            'nik' => '3171999988887777',
        ]);

        $ledgerService = app(LedgerService::class);
        $ledgerService->record($user, 'credit', 500000, 'Saldo Awal Budi');
        $ledgerService->record($user, 'credit', -150000, 'Pembelian Layanan');

        // Verify initial chain
        $this->assertTrue($ledgerService->verifyChain($user, 'credit'));

        // Execute Right to Erasure / Anonymization under UU PDP
        $user->anonymize();
        $user->refresh();

        // PII must be completely cleared or pseudonymized
        $this->assertStringContainsString('Anonymized User', $user->name);
        $this->assertStringContainsString('@anonymized.local', $user->email);
        $this->assertNull($user->phone);
        $this->assertNull($user->address);
        $this->assertNull($user->nik);
        $this->assertFalse((bool) $user->is_active);

        // Cryptographic hash chain of financial transactions MUST REMAIN 100% VALID
        $this->assertTrue($ledgerService->verifyChain($user, 'credit'));
        $this->assertEquals(350000, $user->credit_balance);
    }

    public function test_webhook_logs_store_masked_payload_under_uu_pdp(): void
    {
        $user = User::factory()->create();
        $orderId = 'NCS-PDP-' . time();

        Transaction::create([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'purchase',
            'subtotal' => 100000,
            'ppn' => 0,
            'total' => 100000,
            'credit_used' => 0,
            'final_amount' => 100000,
            'status' => 'pending',
        ]);

        config([
            'payment.default' => 'duitku',
            'payment.drivers.duitku.merchant_code' => 'DTEST',
            'payment.drivers.duitku.api_key' => 'secret_key',
        ]);

        $signature = md5('DTEST' . '100000' . $orderId . 'secret_key');

        $this->postJson('/api/payment/webhook/duitku', [
            'merchantCode' => 'DTEST',
            'amount' => 100000,
            'merchantOrderId' => $orderId,
            'signature' => $signature,
            'resultCode' => '00',
            'customer_email' => 'private.client@domain.com',
            'phone' => '08123456789',
        ]);

        $webhookLog = WebhookLog::where('order_id', $orderId)->first();
        $this->assertNotNull($webhookLog);

        $payload = $webhookLog->payload;
        // Signature and credentials must be redacted
        $this->assertEquals('[REDACTED]', $payload['signature']);
        // Email and phone must be masked
        $this->assertEquals('pr***********t@domain.com', $payload['customer_email']);
        $this->assertEquals('0812****789', $payload['phone']);
    }
}
