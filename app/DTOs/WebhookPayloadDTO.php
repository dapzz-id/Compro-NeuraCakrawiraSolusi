<?php

namespace App\DTOs;

class WebhookPayloadDTO
{
    public function __construct(
        public readonly string $gateway,
        public readonly string $orderId,
        public readonly string $status,
        public readonly float|int $amount,
        public readonly ?string $paymentType = null,
        public readonly ?string $reference = null,
        public readonly array $rawPayload = []
    ) {}

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isFailed(): bool
    {
        return in_array($this->status, ['failed', 'expired', 'cancelled', 'denied']);
    }
}
