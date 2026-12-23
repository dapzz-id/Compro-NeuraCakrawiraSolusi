<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\TicketMessage;

class TicketRepository
{
    public function getUserTickets(int|string $userId)
    {
        return Ticket::where('user_id', $userId)->latest()->get();
    }

    public function getLatestUserTicket(int|string $userId)
    {
        return Ticket::where('user_id', $userId)->latest()->first();
    }

    public function createTicket(array $data)
    {
        return Ticket::create($data);
    }

    public function createMessage(array $data)
    {
        return TicketMessage::create($data);
    }

    public function updateTicket(Ticket $ticket, array $data)
    {
        $ticket->update($data);
        return $ticket;
    }
}
