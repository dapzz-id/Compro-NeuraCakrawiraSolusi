<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Repositories\TicketRepository;
use App\Services\TicketService;
use App\Http\Requests\Client\StoreTicketRequest;
use App\Http\Requests\Client\ReplyTicketRequest;

class TicketController extends Controller
{
    protected $ticketRepo;
    protected $ticketService;

    public function __construct(TicketRepository $ticketRepo, TicketService $ticketService)
    {
        $this->ticketRepo = $ticketRepo;
        $this->ticketService = $ticketService;
    }

    public function index(\Illuminate\Http\Request $request)
    {
        $q = $request->query('q');
        $query = Ticket::where('user_id', auth()->id())->orderBy('created_at', 'desc');
        if (!empty($q)) {
            $query->where(function ($sub) use ($q) {
                $sub->where('subject', 'like', "%{$q}%")
                    ->orWhere('ticket_id', 'like', "%{$q}%")
                    ->orWhere('status', 'like', "%{$q}%");
            });
        }
        $tickets = $query->paginate(10)->withQueryString();
        return view('client.tickets.index', compact('tickets', 'q'));
    }

    public function create()
    {
        return view('client.tickets.create');
    }

    public function store(StoreTicketRequest $request)
    {
        $ticket = $this->ticketService->createTicket(auth()->user(), $request->validated());
        
        // Broadcast notification to admins
        $notifData = [
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'title' => __('New Ticket'),
            'message' => __('A new ticket #:id has been created.', ['id' => $ticket->ticket_id]),
            'type' => 'info',
            'read' => false,
        ];
        event(new \App\Events\TicketNotificationEvent($notifData)); // Broadcast to admin channel
        
        return redirect()->route('client.tickets.show', $ticket->id)->with('success', 'Tiket berhasil dibuat.');
    }

    public function show(Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) abort(403);
        $ticket->load(['messages.user', 'messages.replyTo.user']);
        return view('client.tickets.show', compact('ticket'));
    }

    public function reply(ReplyTicketRequest $request, Ticket $ticket)
    {
        if ($ticket->user_id !== auth()->id()) abort(403);
        
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tickets', 'public');
        }
        
        $this->ticketService->replyTicket(auth()->user(), $ticket, $request->message, $attachmentPath, $request->reply_to_id);

        // Broadcast notification to admins
        $notifData = [
            'id' => (string) \Illuminate\Support\Str::uuid(),
            'title' => __('Ticket Updated'),
            'message' => __('Ticket #:id has been updated by the client.', ['id' => $ticket->ticket_id]),
            'type' => 'info',
            'read' => false,
        ];
        event(new \App\Events\TicketNotificationEvent($notifData)); // Broadcast to admin channel

        return back()->with('success', 'Pesan terkirim.');
    }
}
