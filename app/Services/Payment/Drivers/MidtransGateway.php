<?php

namespace App\Services\Payment\Drivers;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResponseDTO;
use App\DTOs\WebhookPayloadDTO;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransGateway implements PaymentGatewayInterface
{
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: config('payment.drivers.midtrans', []);
        
        Config::$serverKey = $this->config['server_key'] ?? env('MIDTRANS_SERVER_KEY', '');
        Config::$clientKey = $this->config['client_key'] ?? env('MIDTRANS_CLIENT_KEY', '');
        Config::$isProduction = (bool) ($this->config['is_production'] ?? env('MIDTRANS_IS_PRODUCTION', false));
        Config::$isSanitized = (bool) ($this->config['is_sanitized'] ?? true);
        Config::$is3ds = (bool) ($this->config['is_3ds'] ?? true);
    }

    public function getGatewayName(): string
    {
        return 'midtrans';
    }

    /**
     * Generate Midtrans Snap token and redirect URL.
     */
    public function createTransaction(Transaction $transaction, array $params = []): PaymentResponseDTO
    {
        $orderId = $transaction->order_id;
        $grossAmount = (int) round($transaction->final_amount);
        $user = $transaction->user;

        $midtransParams = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $user?->name ?? $transaction->customer_name ?? 'Customer',
                'email' => $user?->email ?? $transaction->customer_email ?? 'customer@example.com',
                'phone' => $user?->phone ?? $transaction->customer_phone ?? '08123456789',
            ],
        ];

        if (!empty($params['item_details'])) {
            $midtransParams['item_details'] = $params['item_details'];
        }

        $returnUrl = $params['return_url'] ?? route('client.transactions.index');
        $midtransParams['callbacks'] = [
            'finish'   => $returnUrl,
            'unfinish' => $returnUrl,
            'error'    => $returnUrl,
        ];

        try {
            $snapToken = Snap::getSnapToken($midtransParams);
            $paymentUrl = 'https://app.midtrans.com/snap/v2/vtweb/' . $snapToken;
            if (!Config::$isProduction) {
                $paymentUrl = 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $snapToken;
            }

            return new PaymentResponseDTO(
                gateway: 'midtrans',
                orderId: $orderId,
                token: $snapToken,
                paymentUrl: $paymentUrl,
                rawResponse: ['snap_token' => $snapToken]
            );
        } catch (\Throwable $e) {
            Log::error('Midtrans Snap generation failed: ' . $e->getMessage(), ['order_id' => $orderId]);
            
            // Fallback token for local/testing
            $mockToken = 'SNAP-' . $orderId;
            return new PaymentResponseDTO(
                gateway: 'midtrans',
                orderId: $orderId,
                token: $mockToken,
                paymentUrl: 'https://app.sandbox.midtrans.com/snap/v2/vtweb/' . $mockToken,
                rawResponse: ['error' => $e->getMessage(), 'fallback' => true]
            );
        }
    }

    /**
     * Verify Midtrans callback signature.
     * Formula: hash('sha512', order_id + status_code + gross_amount + server_key)
     */
    public function verifySignature(Request $request): bool
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $incomingSignature = $request->input('signature_key');

        $serverKey = $this->config['server_key'] ?? env('MIDTRANS_SERVER_KEY', '');

        if (!$orderId || !$statusCode || !$grossAmount || !$incomingSignature || !$serverKey) {
            return false;
        }

        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals(strtolower($expectedSignature), strtolower($incomingSignature));
    }

    /**
     * Parse Midtrans webhook payload.
     */
    public function parseWebhook(Request $request): WebhookPayloadDTO
    {
        $statusRaw = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');
        $paymentType = $request->input('payment_type');

        $status = match ($statusRaw) {
            'capture' => ($paymentType === 'credit_card' && $fraudStatus === 'challenge') ? 'pending' : 'paid',
            'settlement' => 'paid',
            'pending' => 'pending',
            'deny' => 'denied',
            'expire' => 'expired',
            'cancel' => 'cancelled',
            default => 'failed',
        };

        return new WebhookPayloadDTO(
            gateway: 'midtrans',
            orderId: (string) $request->input('order_id'),
            status: $status,
            amount: (float) ($request->input('gross_amount') ?? 0),
            paymentType: $paymentType,
            reference: $request->input('transaction_id'),
            rawPayload: $request->all()
        );
    }
}
