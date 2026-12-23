<?php

namespace Tests\Feature;

use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\Cart;
use App\Models\Service;
use App\Models\ServicePlan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\CheckoutService;
use App\Services\LedgerService;
use App\Services\ProvisioningService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class QueueAndTransactionHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_job_has_after_commit_enabled(): void
    {
        $job = new ProcessSuccessfulPaymentJob('test-uuid');
        $this->assertInstanceOf(\Illuminate\Contracts\Queue\ShouldQueueAfterCommit::class, $job);
        $this->assertTrue((bool) $job->afterCommit);
    }

    public function test_queue_job_is_aborted_when_transaction_rolls_back(): void
    {
        config(['queue.default' => 'database']);

        try {
            DB::transaction(function () {
                ProcessSuccessfulPaymentJob::dispatch('simulated-uuid');
                throw new \RuntimeException('Simulated transaction rollback');
            });
        } catch (\RuntimeException $e) {
            // Expected rollback
        }

        // When transaction rolls back, Database Queue table must NOT contain the job
        $this->assertEquals(0, DB::table('jobs')->count());

        // And when transaction commits successfully, job is safely queued
        DB::transaction(function () {
            ProcessSuccessfulPaymentJob::dispatch('committed-uuid');
        });

        $this->assertEquals(1, DB::table('jobs')->count());
    }

    public function test_checkout_isolates_external_io_and_handles_gateway_failure_without_dirty_db(): void
    {
        $user = User::factory()->create(['credit_balance' => 0]);

        $service = Service::create([
            'name' => 'Enterprise Cluster',
            'slug' => 'enterprise-cluster',
            'description' => 'High availability dedicated Kubernetes cluster',
        ]);

        $plan = ServicePlan::create([
            'service_id' => $service->id,
            'name' => 'Cluster Tier 1',
            'price' => 1000000,
            'duration_months' => 1,
        ]);

        Cart::create([
            'user_id' => $user->id,
            'service_id' => $service->id,
            'service_plan_id' => $plan->id,
        ]);

        $mockGateway = $this->createMock(\App\Contracts\PaymentGatewayInterface::class);
        $mockGateway->method('createTransaction')
            ->willThrowException(new \RuntimeException('Connection timeout to Duitku API'));

        $this->app->instance(\App\Contracts\PaymentGatewayInterface::class, $mockGateway);

        $checkoutService = $this->app->make(CheckoutService::class);

        try {
            $checkoutService->process($user);
            $this->fail('Expected gateway RuntimeException was not thrown.');
        } catch (\RuntimeException $e) {
            $this->assertEquals('Connection timeout to Duitku API', $e->getMessage());
        }

        // Cart items must remain intact, and NO transaction records created in database
        $this->assertCount(1, Cart::where('user_id', $user->id)->get());
        $this->assertCount(0, Transaction::where('user_id', $user->id)->get());
    }

    public function test_job_distributed_lock_prevents_duplicate_concurrent_execution(): void
    {
        $user = User::factory()->create(['credit_balance' => 0]);

        $transaction = Transaction::create([
            'order_id' => 'TOPUP-CONCURRENT-' . time(),
            'user_id' => $user->id,
            'type' => 'topup',
            'subtotal' => 200000,
            'ppn' => 0,
            'total' => 200000,
            'credit_used' => 0,
            'final_amount' => 200000,
            'status' => 'paid',
        ]);

        // Manually acquire distributed lock before job runs to simulate an active parallel worker
        $lockKey = "job_lock_payment_{$transaction->id}";
        $activeLock = Cache::lock($lockKey, 60);
        $this->assertTrue($activeLock->get());

        // Attempt running another worker instance for the same job
        $secondWorkerJob = new ProcessSuccessfulPaymentJob($transaction->id);
        $secondWorkerJob->handle(app(LedgerService::class), app(ProvisioningService::class));

        // The user balance should NOT have been updated by the blocked second worker
        $user->refresh();
        $this->assertEquals(0, $user->credit_balance);

        // Release the lock and run normally
        $activeLock->release();

        $secondWorkerJob->handle(app(LedgerService::class), app(ProvisioningService::class));
        $user->refresh();
        $this->assertEquals(200000, $user->credit_balance);
    }
}
