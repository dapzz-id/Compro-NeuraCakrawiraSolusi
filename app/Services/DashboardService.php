<?php

namespace App\Services;

use App\Models\User;
use App\Repositories\AkunServiceRepository;
use App\Repositories\TransactionRepository;
use App\Repositories\TicketRepository;

class DashboardService
{
    protected $akunServiceRepo;
    protected $transactionRepo;
    protected $ticketRepo;

    public function __construct(
        AkunServiceRepository $akunServiceRepo,
        TransactionRepository $transactionRepo,
        TicketRepository $ticketRepo
    ) {
        $this->akunServiceRepo = $akunServiceRepo;
        $this->transactionRepo = $transactionRepo;
        $this->ticketRepo = $ticketRepo;
    }

    public function getSummary(User $user)
    {
        return [
            'activeServicesCount' => $this->akunServiceRepo->getActiveServicesCount($user->id),
            'latestTransaction' => $this->transactionRepo->getLatestUserTransaction($user->id),
            'latestTicket' => $this->ticketRepo->getLatestUserTicket($user->id),
            'recentTransactions' => $this->transactionRepo->getRecentTransactions($user->id, 3)
        ];
    }
}
