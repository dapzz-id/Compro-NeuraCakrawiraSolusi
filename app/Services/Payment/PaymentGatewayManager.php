<?php

namespace App\Services\Payment;

use App\Contracts\PaymentGatewayInterface;
use App\DTOs\PaymentResponseDTO;
use App\DTOs\WebhookPayloadDTO;
use App\Models\Transaction;
use App\Services\Payment\Drivers\DuitkuGateway;
use App\Services\Payment\Drivers\FluxpayGateway;
use App\Services\Payment\Drivers\MidtransGateway;
use Illuminate\Http\Request;
use InvalidArgumentException;

class PaymentGatewayManager implements PaymentGatewayInterface
{
    protected array $drivers = [];
    protected ?string $defaultDriver = null;

    public function __construct(?string $defaultDriver = null)
    {
        $this->defaultDriver = $defaultDriver ?: config('payment.default', 'duitku');
    }

    /**
     * Get a driver instance by name, or default driver if null.
     */
    public function driver(?string $name = null): PaymentGatewayInterface
    {
        $name = strtolower($name ?: $this->getDefaultDriver());

        if (!isset($this->drivers[$name])) {
            $this->drivers[$name] = $this->createDriver($name);
        }

        return $this->drivers[$name];
    }

    /**
     * Factory for creating driver instances.
     */
    protected function createDriver(string $name): PaymentGatewayInterface
    {
        return match ($name) {
            'duitku' => new DuitkuGateway(config('payment.drivers.duitku', [])),
            'midtrans' => new MidtransGateway(config('payment.drivers.midtrans', [])),
            'fluxpay', 'flupay' => new FluxpayGateway(config('payment.drivers.fluxpay', [])),
            default => throw new InvalidArgumentException("Payment gateway driver [{$name}] is not supported."),
        };
    }

    public function getDefaultDriver(): string
    {
        return $this->defaultDriver ?: config('payment.default', 'duitku');
    }

    public function setDefaultDriver(string $name): self
    {
        $this->defaultDriver = $name;
        return $this;
    }

    public function createTransaction(Transaction $transaction, array $params = []): PaymentResponseDTO
    {
        return $this->driver()->createTransaction($transaction, $params);
    }

    public function verifySignature(Request $request): bool
    {
        return $this->driver()->verifySignature($request);
    }

    public function parseWebhook(Request $request): WebhookPayloadDTO
    {
        return $this->driver()->parseWebhook($request);
    }

    public function getGatewayName(): string
    {
        return $this->driver()->getGatewayName();
    }
}
