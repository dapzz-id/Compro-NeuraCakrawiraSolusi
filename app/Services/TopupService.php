<?php

namespace App\Services;

use App\Contracts\PaymentGatewayInterface;
use App\Models\Transaction;
use App\Models\User;
use App\Repositories\TransactionRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TopupService
{
    protected TransactionRepository $transactionRepo;
    protected PaymentGatewayInterface $paymentGateway;

    public function __construct(TransactionRepository $transactionRepo, PaymentGatewayInterface $paymentGateway)
    {
        $this->transactionRepo = $transactionRepo;
        $this->paymentGateway = $paymentGateway;
    }

    public function createTopup($user, $amount)
    {
        $ppn = 0;
        $total = (float) $amount;
        $orderId = 'TOPUP-' . time() . '-' . Str::random(8);

        $itemDetails = [
            [
                'id' => 'TOPUP',
                'price' => (int) $total,
                'quantity' => 1,
                'name' => 'Top-up Saldo Kredit',
            ]
        ];

        // 1. External Network I/O is performed outside database transaction
        $tempTransaction = new Transaction([
            'order_id' => $orderId,
            'user_id' => $user->id,
            'type' => 'topup',
            'final_amount' => $total,
        ]);
        $tempTransaction->setRelation('user', $user);

        $paymentResponse = $this->paymentGateway->createTransaction($tempTransaction, [
            'item_details' => $itemDetails,
        ]);

        $snapToken = $paymentResponse->token;
        $paymentUrl = $paymentResponse->paymentUrl;

        // 2. High-speed atomic DB transaction under lock hierarchy with deadlock auto-retry
        $transaction = DB::transaction(function () use ($user, $orderId, $amount, $ppn, $total, $snapToken) {
            // Global lock order: User first
            $lockedUser = User::where('id', $user->id)->lockForUpdate()->firstOrFail();

            return $this->transactionRepo->create([
                'order_id' => $orderId,
                'user_id' => $lockedUser->id,
                'type' => 'topup',
                'subtotal' => $amount,
                'ppn' => $ppn,
                'total' => $total,
                'credit_used' => 0,
                'final_amount' => $total,
                'status' => 'pending',
                'snap_token' => $snapToken,
            ]);
        }, attempts: 5);

        return [
            'snapToken' => $snapToken,
            'paymentUrl' => $paymentUrl,
            'transaction' => $transaction,
        ];
    }
}
