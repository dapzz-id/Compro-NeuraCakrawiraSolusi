<?php

namespace App\Http\Controllers;

use App\DTOs\WebhookPayloadDTO;
use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\WebhookLog;
use App\Repositories\TransactionRepository;
use App\Services\Payment\PaymentGatewayManager;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PaymentWebhookController extends Controller
{
    protected PaymentGatewayManager $gatewayManager;
    protected TransactionRepository $transactionRepo;

    public function __construct(
        PaymentGatewayManager $gatewayManager,
        TransactionRepository $transactionRepo
    ) {
        $this->gatewayManager = $gatewayManager;
        $this->transactionRepo = $transactionRepo;
    }

    /**
     * Handle incoming webhook for specified or default gateway.
     */
    public function handle(Request $request, ?string $gateway = null): JsonResponse
    {
        $gatewayName = $gateway ?: $this->gatewayManager->getDefaultDriver();
        
        try {
            $driver = $this->gatewayManager->driver($gatewayName);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => 'Unsupported payment gateway: ' . $gatewayName], 400);
        }

        // 1. Cryptographic signature verification
        if (!$driver->verifySignature($request)) {
            Log::warning("Payment webhook signature verification failed for gateway: {$gatewayName}", [
                'ip' => $request->ip(),
                'payload' => $request->all(),
            ]);

            return response()->json(['message' => 'Invalid webhook signature'], 400);
        }

        // 2. Parse standardized webhook payload
        $payload = $driver->parseWebhook($request);

        if (empty($payload->orderId)) {
            return response()->json(['message' => 'Order ID is missing in webhook payload'], 400);
        }

        // 3. Process status update and dispatch job inside atomic database transaction with pessimistic locking
        return DB::transaction(function () use ($driver, $payload) {
            $transaction = $this->transactionRepo->findByOrderIdWithLock($payload->orderId);

            if (!$transaction) {
                Log::error("Payment webhook received for non-existent order: {$payload->orderId}");
                return response()->json(['message' => 'Transaction not found'], 404);
            }

            // Idempotency check 1: already paid
            if ($transaction->status === 'paid' && $payload->isPaid()) {
                return response()->json([
                    'message' => 'Webhook already processed (Idempotent)',
                    'order_id' => $payload->orderId,
                ], 200);
            }

            // Idempotency check 2: already recorded in webhook_logs
            $alreadyLogged = WebhookLog::where('gateway', $driver->getGatewayName())
                ->where('order_id', $transaction->order_id)
                ->where('status', 'processed')
                ->exists();

            if ($alreadyLogged && $payload->isPaid()) {
                return response()->json([
                    'message' => 'Webhook event already logged and processed',
                    'order_id' => $payload->orderId,
                ], 200);
            }

            // State mutation based on webhook status
            if ($payload->isPaid()) {
                $this->transactionRepo->update($transaction, [
                    'status' => 'paid',
                    'payment_type' => $payload->paymentType ?? $transaction->payment_type,
                ]);

                // Record unique webhook audit log with UU PDP compliant sanitized payload
                WebhookLog::create([
                    'gateway' => $driver->getGatewayName(),
                    'order_id' => $transaction->order_id,
                    'event_id' => $payload->reference,
                    'status' => 'processed',
                    'payload' => \App\Services\Security\DataMaskingService::sanitizePayload($payload->rawPayload),
                ]);

                // Dispatch asynchronous fulfillment to queue worker
                ProcessSuccessfulPaymentJob::dispatch($transaction->id);
            } elseif ($payload->isPending()) {
                $this->transactionRepo->update($transaction, ['status' => 'pending']);
            } elseif ($payload->isFailed()) {
                // FluxPay links expire in 30 minutes, while Neura keeps pending invoices payable for 24 hours.
                if ($driver->getGatewayName() === 'fluxpay'
                    && $transaction->status === 'pending'
                    && $transaction->created_at
                    && $transaction->created_at->gt(now()->subHours(24))) {
                    $webhookFluxpayId = $payload->rawPayload['data']['id'] ?? null;
                    if ($transaction->snap_token === null || $webhookFluxpayId === $transaction->snap_token) {
                        $this->transactionRepo->update($transaction, ['snap_token' => null]);
                    }
                } else {
                    $this->transactionRepo->update($transaction, ['status' => $payload->status]);
                }
            }

            return response()->json([
                'message' => 'Webhook handled successfully',
                'order_id' => $transaction->order_id,
                'status' => $transaction->status,
            ], 200);
        }, attempts: 5);
    }
}
