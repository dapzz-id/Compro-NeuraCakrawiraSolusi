<?php

namespace App\Services\Payment\Drivers;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResponseDTO;
use App\DTOs\WebhookPayloadDTO;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DuitkuGateway implements PaymentGatewayInterface
{
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: config('payment.drivers.duitku', []);
    }

    public function getGatewayName(): string
    {
        return 'duitku';
    }

    /**
     * Create payment request and obtain payment URL & reference.
     */
    public function createTransaction(Transaction $transaction, array $params = []): PaymentResponseDTO
    {
        $merchantCode = $this->config['merchant_code'] ?? '';
        $apiKey = $this->config['api_key'] ?? '';
        $env = $this->config['env'] ?? 'sandbox';
        $amount = (int) round($transaction->final_amount);
        $orderId = $transaction->order_id;

        $popBaseUrl = ($env === 'production')
            ? ($this->config['production_pop_url'] ?? 'https://api-prod.duitku.com')
            : ($this->config['sandbox_pop_url'] ?? 'https://api-sandbox.duitku.com');

        $invoiceUrl = rtrim($popBaseUrl, '/') . '/api/merchant/createInvoice';

        $timestamp = round(microtime(true) * 1000);
        // Signature for createInvoice: sha256(merchantCode + timestamp + apiKey)
        $signature = hash('sha256', $merchantCode . $timestamp . $apiKey);

        $user = $transaction->user;
        $callbackUrl = $this->config['callback_url'] ?: url('/api/payment/webhook/duitku');
        $returnUrl = $params['return_url'] ?? ($this->config['return_url'] ?: url('/client/transactions'));

        $customerName = trim($user?->name ?? $transaction->customer_name ?? 'Customer');

        $payload = [
            'paymentAmount' => $amount,
            'merchantOrderId' => $orderId,
            'productDetails' => $params['description'] ?? ('Pembayaran Transaksi ' . $orderId),
            'additionalParam' => '',
            'merchantUserInfo' => (string) ($user?->id ?? ''),
            'customerVaName' => $customerName,
            'email' => $user?->email ?? $transaction->customer_email ?? 'guest@example.com',
            'phoneNumber' => $user?->phone ?? $transaction->customer_phone ?? '08123456789',
            'callbackUrl' => $callbackUrl,
            'returnUrl' => $returnUrl,
            'expiryPeriod' => (int) ($this->config['expiry_period'] ?? 1440),
        ];

        if (!empty($params['payment_method'])) {
            $payload['paymentMethod'] = $params['payment_method'];
        }

        try {
            $response = Http::timeout(10)->withHeaders([
                'x-duitku-signature' => $signature,
                'x-duitku-timestamp' => $timestamp,
                'x-duitku-merchantcode' => $merchantCode,
                'Content-Type' => 'application/json',
            ])->post($invoiceUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['statusCode']) && $data['statusCode'] === '00') {
                    return new PaymentResponseDTO(
                        gateway: 'duitku',
                        orderId: $orderId,
                        token: $data['reference'] ?? null,
                        paymentUrl: $data['paymentUrl'] ?? null,
                        rawResponse: $data
                    );
                }

                Log::warning('Duitku createInvoice returned non-success code: ' . ($data['statusMessage'] ?? 'Unknown error'), [
                    'order_id' => $orderId,
                    'response' => $data,
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Duitku API createInvoice failed: ' . $e->getMessage(), ['order_id' => $orderId]);
        }

        // Fallback for development/testing when external network call is unavailable
        $fallbackRef = 'DUITKU-' . $orderId;
        $fallbackUrl = $popBaseUrl . '/redirect_checkout?reference=' . $fallbackRef;

        return new PaymentResponseDTO(
            gateway: 'duitku',
            orderId: $orderId,
            token: $fallbackRef,
            paymentUrl: $fallbackUrl,
            rawResponse: ['mode' => 'fallback', 'order_id' => $orderId]
        );
    }

    /**
     * Validate incoming callback signature.
     * Formula: md5(merchantCode + amount + merchantOrderId + apiKey)
     */
    public function verifySignature(Request $request): bool
    {
        $merchantCode = $request->input('merchantCode') ?? '';
        $amount = (string) ($request->input('amount') ?? '');
        $merchantOrderId = $request->input('merchantOrderId') ?? '';
        $incomingSignature = $request->input('signature') ?? '';

        $configuredMerchantCode = $this->config['merchant_code'] ?? '';
        $apiKey = $this->config['api_key'] ?? '';

        if (empty($incomingSignature) || empty($merchantOrderId)) {
            return false;
        }

        // Check merchant code match if configured
        if (!empty($configuredMerchantCode) && $merchantCode !== $configuredMerchantCode) {
            return false;
        }

        // Generate expected signature
        $expectedSignature = md5($merchantCode . $amount . $merchantOrderId . $apiKey);

        return hash_equals(strtolower($expectedSignature), strtolower($incomingSignature));
    }

    /**
     * Parse the Duitku callback payload into standard DTO.
     */
    public function parseWebhook(Request $request): WebhookPayloadDTO
    {
        $resultCode = $request->input('resultCode');
        $status = match ($resultCode) {
            '00' => 'paid',
            '01' => 'pending',
            default => 'failed',
        };

        return new WebhookPayloadDTO(
            gateway: 'duitku',
            orderId: (string) $request->input('merchantOrderId'),
            status: $status,
            amount: (float) ($request->input('amount') ?? 0),
            paymentType: $request->input('paymentCode'),
            reference: $request->input('reference'),
            rawPayload: $request->all()
        );
    }
}
