<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ExpireTransactionsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'transactions:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Expire pending transactions older than 24 hours as a fallback';

    /**
     * Execute the console command.
     */
    public function handle(\App\Repositories\TransactionRepository $transactionRepo)
    {
        $expiredCount = $transactionRepo->expireStaleTransactions(24);

        $this->info("Expired {$expiredCount} transactions.");
    }
}
