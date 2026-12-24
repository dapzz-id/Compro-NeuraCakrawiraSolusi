<?php

namespace App\Services\Payment\Drivers;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResponseDTO;
use App\DTOs\WebhookPayloadDTO;
use App\Jobs\ProcessSuccessfulPaymentJob;
use App\Models\Transaction;
use App\Models\WebhookLog;
use App\Services\Security\DataMaskingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FluxpayGateway implements PaymentGatewayInterface
{
    protected array $config;

    public function __construct(array $config = [])
    {
        $this->config = $config ?: config('payment.drivers.fluxpay', []);
    }

    public function getGatewayName(): string
    {
        return 'fluxpay';
    }

    /**
     * Build FluxPay API v1 request headers.
     */
    protected function buildHeaders(?string $idempotencyKey = null): array
    {
        $headers = [
            'X-Project-Slug' => (string) ($this->config['project_slug'] ?? ''),
            'Authorization' => 'Bearer ' . (string) ($this->config['api_key'] ?? ''),
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
        ];

        if ($idempotencyKey !== null && $idempotencyKey !== '') {
            $normalized = strlen($idempotencyKey) < 8
                ? 'fluxpay-' . $idempotencyKey
                : $idempotencyKey;
            $headers['Idempotency-Key'] = substr($normalized, 0, 64);
        }

        return $headers;
    }

    protected function getBaseUrl(): string
    {
        return rtrim((string) ($this->config['base_url'] ?? 'https://api.fluxpay.id/v1'), '/');
    }

    protected function hasCredentials(): bool
    {
        return !empty($this->config['project_slug']) && !empty($this->config['api_key']);
    }

    /**
     * Normalize Indonesian phone number to 08xxx format when present.
     */
    protected function normalizePhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $clean = preg_replace('/[^\d+]/', '', $phone);
        if ($clean === '' || $clean === null) {
            return null;
        }

        if (str_starts_with($clean, '+62')) {
            $clean = '0' . substr($clean, 3);
        } elseif (str_starts_with($clean, '62')) {
            $clean = '0' . substr($clean, 2);
        }

        return $clean !== '' ? $clean : null;
    }

    /**
     * Create payment transaction on FluxPay API v1.
     */
    public function createTransaction(Transaction $transaction, array $params = []): PaymentResponseDTO
    {
        $orderId = (string) $transaction->order_id;
        $referenceId = substr($orderId, 0, 64);
        $amount = (int) round($transaction->final_amount);
        $user = $transaction->user;
        $chargeType = strtolower((string) ($params['charge_type'] ?? 'payment_link'));

        $customer = [
            'name' => mb_substr(trim((string) ($user?->name ?? $transaction->customer_name ?? 'Customer')), 0, 100),
        ];

        $email = $user?->email ?? $transaction->customer_email ?? null;
        if (is_string($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $customer['email'] = $email;
        }

        $phone = $this->normalizePhone($params['phone'] ?? ($user?->phone ?? $transaction->customer_phone ?? null));
        if ($phone !== null) {
            $customer['phone'] = $phone;
        } elseif ($chargeType === 'ewallet') {
            $customer['phone'] = '081234567890';
        }

        $payload = [
            'reference_id' => $referenceId,
            'amount' => $amount,
            'description' => mb_substr((string) ($params['description'] ?? ('Pembayaran Transaksi ' . $orderId)), 0, 255),
            'customer' => $customer,
            'metadata' => array_merge([
                'order_id' => $orderId,
                'type' => (string) ($transaction->type ?? 'purchase'),
            ], is_array($params['metadata'] ?? null) ? $params['metadata'] : []),
        ];

        $baseUrl = $this->getBaseUrl();

        switch ($chargeType) {
            case 'qris':
                $endpoint = $baseUrl . '/charges/qris';
                break;

            case 'va':
                $endpoint = $baseUrl . '/charges/va';
                $payload['bank'] = (string) ($params['bank'] ?? 'bri');
                break;

            case 'ewallet':
                $endpoint = $baseUrl . '/charges/ewallet';
                $payload['provider'] = (string) ($params['provider'] ?? 'shopeepay');
                break;

            case 'retail':
                $endpoint = $baseUrl . '/charges/retail';
                $payload['retailer'] = (string) ($params['retailer'] ?? 'alfamart');
                break;

            case 'payment_link':
            default:
                $endpoint = $baseUrl . '/payment-links';
                $methods = $params['methods'] ?? ($this->config['methods'] ?? []);
                if (is_array($methods) && !empty($methods)) {
                    $payload['methods'] = array_values($methods);
                }

                $returnUrl = $params['return_url'] ?? (($this->config['return_url'] ?? null) ?: url('/client/transactions'));
                if (is_string($returnUrl) && str_starts_with($returnUrl, 'https://')) {
                    $payload['return_url'] = $returnUrl;
                }

                $cancelUrl = $params['cancel_url'] ?? (($this->config['cancel_url'] ?? null) ?: url('/client/transactions'));
                if (is_string($cancelUrl) && str_starts_with($cancelUrl, 'https://')) {
                    $payload['cancel_url'] = $cancelUrl;
                }
                break;
        }

        if ($this->hasCredentials()) {
            $isStrictProduction = !empty($this->config['is_production']) && empty($params['allow_fallback']);

            try {
                $response = Http::timeout(15)
                    ->withHeaders($this->buildHeaders($params['idempotency_key'] ?? $referenceId))
                    ->post($endpoint, $payload);

                $body = $response->json();

                if ($response->successful() && is_array($body) && ($body['success'] ?? false) === true && is_array($body['data'] ?? null)) {
                    $trxData = $body['data'];
                    $token = $trxData['id'] ?? null;
                    $paymentUrl = $trxData['checkout_url'] ?? ($trxData['payment']['checkout_url'] ?? null);

                    return new PaymentResponseDTO(
                        gateway: 'fluxpay',
                        orderId: $orderId,
                        token: $token,
                        paymentUrl: $paymentUrl,
                        rawResponse: $body
                    );
                }

                Log::warning('FluxPay transaction creation returned non-success response', [
                    'order_id' => $orderId,
                    'status' => $response->status(),
                    'error_code' => $body['error']['code'] ?? null,
                    'error_message' => $body['error']['message'] ?? null,
                    'request_id' => $body['request_id'] ?? $response->header('X-Request-Id'),
                ]);

                if ($isStrictProduction) {
                    throw new \RuntimeException('FluxPay: ' . ($body['error']['message'] ?? 'Gagal membuat tautan pembayaran.'));
                }
            } catch (\Throwable $e) {
                Log::error('FluxPay API request failed: ' . $e->getMessage(), [
                    'order_id' => $orderId,
                    'endpoint' => $endpoint,
                ]);

                if ($isStrictProduction) {
                    throw $e instanceof \RuntimeException
                        ? $e
                        : new \RuntimeException('FluxPay: ' . $e->getMessage(), 0, $e);
                }
            }
        }

        // Fallback for local development/testing when credentials or network are unavailable
        $fallbackRef = 'FLUXPAY-' . $orderId;
        $fallbackUrl = 'https://fluxpay.id/pay/' . $fallbackRef;

        return new PaymentResponseDTO(
            gateway: 'fluxpay',
            orderId: $orderId,
            token: $fallbackRef,
            paymentUrl: $fallbackUrl,
            rawResponse: ['mode' => 'fallback', 'order_id' => $orderId]
        );
    }

    /**
     * Fetch active payment methods from FluxPay API v1.
     */
    public function getPaymentMethods(?string $type = null): array
    {
        if (!$this->hasCredentials()) {
            return [];
        }

        try {
            $query = $type ? ['type' => $type] : [];
            $response = Http::timeout(10)
                ->withHeaders($this->buildHeaders())
                ->get($this->getBaseUrl() . '/payment-methods', $query);

            $body = $response->json();
            if ($response->successful() && is_array($body) && ($body['success'] ?? false) === true) {
                return is_array($body['data'] ?? null) ? $body['data'] : [];
            }
        } catch (\Throwable $e) {
            Log::warning('FluxPay getPaymentMethods failed: ' . $e->getMessage());
        }

        return [];
    }

    /**
     * Fetch a FluxPay transaction status by FluxPay transaction ID.
     */
    public function getTransaction(string $transactionId): ?array
    {
        if (!$this->hasCredentials() || $transactionId === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($this->buildHeaders())
                ->get($this->getBaseUrl() . '/transactions/' . urlencode($transactionId));

            $body = $response->json();
            if ($response->successful() && is_array($body) && ($body['success'] ?? false) === true && is_array($body['data'] ?? null)) {
                return $body['data'];
            }
        } catch (\Throwable $e) {
            Log::warning('FluxPay getTransaction failed: ' . $e->getMessage(), [
                'transaction_id' => $transactionId,
            ]);
        }

        return null;
    }

    /**
     * Fetch a FluxPay transaction status by merchant reference_id.
     */
    public function getTransactionByReference(string $referenceId): ?array
    {
        if (!$this->hasCredentials() || $referenceId === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($this->buildHeaders())
                ->get($this->getBaseUrl() . '/transactions', ['reference_id' => $referenceId]);

            $body = $response->json();
            if ($response->successful() && is_array($body) && ($body['success'] ?? false) === true) {
                $data = $body['data'] ?? null;
                if (!is_array($data)) {
                    return null;
                }

                return isset($data['id']) ? $data : ($data[0] ?? null);
            }
        } catch (\Throwable $e) {
            Log::warning('FluxPay getTransactionByReference failed: ' . $e->getMessage(), [
                'reference_id' => $referenceId,
            ]);
        }

        return null;
    }

    /**
     * Atomically confirm and mark a pending transaction as paid from a verified FluxPay API payload.
     */
    public function confirmPaidTransactionFromApi(Transaction $transaction, array $remote): bool
    {
        if (($remote['status'] ?? null) !== 'paid'
            || ($remote['reference_id'] ?? null) !== $transaction->order_id
            || (int) ($remote['amount'] ?? 0) < (int) round($transaction->final_amount)) {
            return false;
        }

        return DB::transaction(function () use ($transaction, $remote) {
            $lockedTx = Transaction::where('id', $transaction->id)->lockForUpdate()->first();
            if (!$lockedTx || $lockedTx->status === 'paid') {
                return false;
            }

            $alreadyLogged = WebhookLog::where('gateway', 'fluxpay')
                ->where('order_id', $lockedTx->order_id)
                ->where('status', 'processed')
                ->exists();

            if ($alreadyLogged) {
                return false;
            }

            $lockedTx->update([
                'status' => 'paid',
                'payment_type' => $remote['method'] ?? ($remote['type'] ?? $lockedTx->payment_type),
            ]);

            WebhookLog::create([
                'gateway' => 'fluxpay',
                'order_id' => $lockedTx->order_id,
                'event_id' => $remote['id'] ?? null,
                'status' => 'processed',
                'payload' => DataMaskingService::sanitizePayload($remote),
            ]);

            ProcessSuccessfulPaymentJob::dispatch($lockedTx->id);

            return true;
        }, attempts: 5);
    }

    /**
     * Cancel a pending FluxPay transaction.
     */
    public function cancelTransaction(string $transactionId): ?array
    {
        if (!$this->hasCredentials() || $transactionId === '') {
            return null;
        }

        try {
            $response = Http::timeout(10)
                ->withHeaders($this->buildHeaders())
                ->post($this->getBaseUrl() . '/transactions/' . urlencode($transactionId) . '/cancel');

            $body = $response->json();
            if ($response->successful() && is_array($body) && ($body['success'] ?? false) === true && is_array($body['data'] ?? null)) {
                return $body['data'];
            }
        } catch (\Throwable $e) {
            Log::warning('FluxPay cancelTransaction failed: ' . $e->getMessage(), [
                'transaction_id' => $transactionId,
            ]);
        }

        return null;
    }

    /**
     * Verify FluxPay webhook signature.
     * Signature = HMAC-SHA256("{timestamp}.{rawBody}", api_key), with 5-minute replay tolerance.
     */
    public function verifySignature(Request $request): bool
    {
        $apiKey = (string) ($this->config['api_key'] ?? '');
        $timestamp = (string) ($request->header('X-FluxPay-Timestamp') ?? '');
        $signature = (string) ($request->header('X-FluxPay-Signature') ?? '');

        if ($apiKey === '' || $timestamp === '' || !ctype_digit($timestamp) || $signature === '') {
            return false;
        }

        $tolerance = (int) ($this->config['webhook_tolerance'] ?? 300);
        if ($tolerance > 0 && abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }

        $rawBody = (string) $request->getContent();
        if ($rawBody === '' && !empty($request->all())) {
            $rawBody = (string) json_encode($request->all(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $rawBody, $apiKey);

        return hash_equals($expected, strtolower($signature));
    }

    /**
     * Parse incoming FluxPay webhook payload into standardized DTO.
     */
    public function parseWebhook(Request $request): WebhookPayloadDTO
    {
        $payload = !empty($request->all())
            ? $request->all()
            : (json_decode((string) $request->getContent(), true) ?: []);

        $event = (string) ($payload['event'] ?? $request->header('X-FluxPay-Event') ?? '');
        $data = is_array($payload['data'] ?? null) ? $payload['data'] : $payload;

        $status = match ($event) {
            'transaction.paid' => 'paid',
            'transaction.expired' => 'expired',
            'transaction.cancelled' => 'cancelled',
            'transaction.failed' => 'failed',
            default => match ((string) ($data['status'] ?? '')) {
                'paid' => 'paid',
                'pending' => 'pending',
                'expired' => 'expired',
                'cancelled' => 'cancelled',
                default => 'failed',
            },
        };

        $reference = ($request->header('X-FluxPay-Event-Id')
            ?: ($payload['id'] ?? ($data['id'] ?? null))) ?: null;

        return new WebhookPayloadDTO(
            gateway: 'fluxpay',
            orderId: (string) ($data['reference_id'] ?? ''),
            status: $status,
            amount: (float) ($data['amount'] ?? 0),
            paymentType: $data['method'] ?? ($data['type'] ?? null),
            reference: $reference ? (string) $reference : null,
            rawPayload: $payload
        );
    }
}
