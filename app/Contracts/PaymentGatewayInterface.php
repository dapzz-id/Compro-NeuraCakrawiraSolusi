<?php

namespace App\Contracts;

use App\DTOs\PaymentResponseDTO;
use App\DTOs\WebhookPayloadDTO;
use App\Models\Transaction;
use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    /**
     * Create a payment transaction on the gateway.
     */
    public function createTransaction(Transaction $transaction, array $params = []): PaymentResponseDTO;

    /**
     * Verify the authenticity of an incoming webhook / callback signature.
     */
    public function verifySignature(Request $request): bool;

    /**
     * Parse the incoming callback / webhook payload into a normalized DTO.
     */
    public function parseWebhook(Request $request): WebhookPayloadDTO;

    /**
     * Get gateway identifier name.
     */
    public function getGatewayName(): string;
}
