<?php

namespace Tests\Feature;

use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\Cart;
use App\Models\Ledger;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\LedgerService;
use App\Services\ProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancialTransactionACIDTest extends TestCase
{
    use RefreshDatabase;

    public function test_ledger_record_maintains_cryptographic_hash_integrity(): void
    {
        $user = User::factory()->create([
            'credit_balance' => 0,
            'commission_balance' => 0,
        ]);

        $ledgerService = app(LedgerService::class);

        $l1 = $ledgerService->record($user, 'credit', 100000, 'Top-up 1');
        $l2 = $ledgerService->record($user, 'credit', 50000, 'Top-up 2');
        $l3 = $ledgerService->record($user, 'credit', -30000, 'Purchase 1');

        $user->refresh();
        $this->assertEquals(120000, $user->credit_balance);

        // Verify cryptographic hash chain
        $this->assertTrue($ledgerService->verifyChain($user, 'credit'));

        // Tampering attempt test: modify balance_after in database directly
        $tamperedLedger = Ledger::where('user_id', $user->id)->first();
        $tamperedLedger->balance_after = 999999;
        $tamperedLedger->save();

        // Chain verification MUST detect tampering
        $this->assertFalse($ledgerService->verifyChain($user, 'credit'));
    }

    public function test_checkout_rolls_back_atomically_if_failure_occurs(): void
    {
        $user = User::factory()->create(['credit_balance' => 0]);

        $service = Service::create([
            'name' => 'Dedicated Cloud Server',
            'slug' => 'dedicated-cloud-server',
            'description' => 'High performance enterprise cloud instance',
        ]);

        $plan = ServicePlan::create([
            'service_id' => $service->id,
            'name' => 'Plan Pro',
            'price' => 500000,
            'duration_months' => 1,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
        ]);

        $this->assertCount(1, Cart::where('user_id', $user->id)->get());

        // Mock payment gateway to throw exception during transaction creation
        $mockGateway = $this->createMock(\App\Contracts\PaymentGatewayInterface::class);
        $mockGateway->method('createTransaction')
            ->willThrowException(new \RuntimeException('Payment gateway timeout'));

        $this->app->instance(\App\Contracts\PaymentGatewayInterface::class, $mockGateway);

        $checkoutService = $this->app->make(CheckoutService::class);

        try {
            $checkoutService->process($user);
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (\RuntimeException $e) {
            $this->assertEquals('Payment gateway timeout', $e->getMessage());
        }

        // Assert ATOMIC ROLLBACK: Cart MUST still have the item, and NO transaction records created
        $this->assertCount(1, Cart::where('user_id', $user->id)->get());
        $this->assertCount(0, Transaction::where('user_id', $user->id)->get());
    }

    public function test_process_successful_payment_job_credits_topup_and_sends_notification(): void
    {
        $user = User::factory()->create(['credit_balance' => 0]);

        $transaction = Transaction::create([
            'order_id' => 'TOPUP-' . time(),
            'user_id' => $user->id,
            'type' => 'topup',
            'subtotal' => 300000,
            'ppn' => 0,
            'total' => 300000,
            'credit_used' => 0,
            'final_amount' => 300000,
            'status' => 'paid',
        ]);

        $job = new ProcessSuccessfulPaymentJob($transaction->id);
        $job->handle(app(LedgerService::class), app(ProvisioningService::class));

        $user->refresh();
        $this->assertEquals(300000, $user->credit_balance);

        // Assert notification created
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'type' => 'success',
        ]);
    }
}
