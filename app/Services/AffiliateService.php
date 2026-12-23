<?php

namespace App\Services;

use App\Models\User;
use App\Services\LedgerService;

class AffiliateService
{
    protected $ledgerService;

    public function __construct(LedgerService $ledgerService)
    {
        $this->ledgerService = $ledgerService;
    }

    public function convertCommission(User $user)
    {
        $fee = 10000;
        
        if ($user->commission_balance < $fee) {
            throw new \Exception('Saldo komisi tidak cukup untuk biaya konversi (Min Rp 10.000).');
        }

        $amountToConvert = $user->commission_balance;
        
        // Deduct from commission
        $this->ledgerService->record($user, 'commission', -$amountToConvert, 'Konversi Komisi ke Saldo Akun');
        
        // Add to credit (minus 10k fee)
        $this->ledgerService->record($user, 'credit', $amountToConvert - $fee, 'Penerimaan Konversi Komisi (Setelah Biaya 10rb)');

        return true;
    }

    public function withdrawCommission(User $user, array $data)
    {
        $amount = $data['amount'];
        $serviceFeePercent = 0.02; // 2%
        $midtransFee = 5000; // Mock Midtrans IRIS fee

        if ($user->commission_balance < $amount) {
            throw new \Exception('Saldo komisi tidak mencukupi.');
        }

        $serviceFee = $amount * $serviceFeePercent;
        $netPayout = $amount - $serviceFee - $midtransFee;

        // Call Midtrans IRIS API
        $irisKey = env('MIDTRANS_IRIS_KEY');
        $isProduction = env('MIDTRANS_IS_PRODUCTION', false);
        $baseUrl = $isProduction ? 'https://app.midtrans.com/iris/api/v1' : 'https://app.sandbox.midtrans.com/iris/api/v1';

        $response = \Illuminate\Support\Facades\Http::withBasicAuth($irisKey, '')
            ->post($baseUrl . '/payouts', [
                'payouts' => [
                    [
                        'beneficiary_name' => $data['account_name'],
                        'beneficiary_account' => $data['account_number'],
                        'beneficiary_bank' => $data['bank_name'],
                        'amount' => (string)$netPayout,
                        'notes' => "Withdrawal commission from Neura Cakrawira Solusi"
                    ]
                ]
            ]);

        if (!$response->successful()) {
            throw new \Exception('Gagal memproses penarikan dana via IRIS: ' . $response->body());
        }

        // Record Ledger
        $this->ledgerService->record($user, 'commission', -$amount, "Penarikan Dana ke {$data['bank_name']} {$data['account_number']} (Net: Rp " . number_format($netPayout, 0, ',', '.') . ")");

        return true;
    }
}
