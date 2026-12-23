<?php

namespace App\Services;

use App\Models\User;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TicketService
{
    protected $ticketRepo;

    public function __construct(TicketRepository $ticketRepo)
    {
        $this->ticketRepo = $ticketRepo;
    }

    public function createTicket(User $user, array $data)
    {
        return DB::transaction(function () use ($user, $data) {
            $ticket = $this->ticketRepo->createTicket([
                'user_id' => $user->id,
                'ticket_id' => 'TKT-' . strtoupper(Str::random(6)),
                'subject' => $data['subject'],
                'priority' => $data['priority'],
                'status' => 'open',
            ]);

            $this->ticketRepo->createMessage([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'message' => $data['message'],
            ]);

            return $ticket;
        });
    }

    public function replyTicket(User $user, Ticket $ticket, string $message, $attachmentPath = null, $replyToId = null)
    {
        return DB::transaction(function () use ($user, $ticket, $message, $attachmentPath, $replyToId) {
            $this->ticketRepo->createMessage([
                'ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'reply_to_id' => $replyToId,
                'message' => $message,
                'attachment_path' => $attachmentPath,
            ]);

            $this->ticketRepo->updateTicket($ticket, ['status' => 'open']);
        });
    }
}
