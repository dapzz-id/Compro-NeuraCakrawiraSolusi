<?php

namespace App\DTOs;

class PaymentResponseDTO
{
    public function __construct(
        public readonly string $gateway,
        public readonly string $orderId,
        public readonly ?string $token,
        public readonly ?string $paymentUrl,
        public readonly array $rawResponse = []
    ) {}
}
