<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketMessage;
use App\Models\Notification;
use App\Models\AkunService;
use App\Models\ServicePlan;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Contracts\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $status = $request->input('status');

        if ($request->ajax() || $request->wantsJson()) {
            $term = $request->query('term', $q);
            $results = Ticket::with('user')
                ->when($term, function ($query) use ($term) {
                    $query->where('subject', 'like', "%{$term}%")
                          ->orWhere('ticket_id', 'like', "%{$term}%")
                          ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$term}%"));
                })
                ->limit(8)
                ->get()
                ->map(fn($t) => [
                    'label' => "#{$t->ticket_id} - {$t->subject}",
                    'sub'   => ($t->user->name ?? 'User') . ' • ' . ucfirst($t->status),
                    'value' => $t->ticket_id,
                ]);
            return response()->json($results);
        }

        $tickets = Ticket::with('user')
            ->when($q, function($query) use ($q) {
                $query->where('subject', 'like', "%$q%")
                      ->orWhere('ticket_id', 'like', "%$q%");
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.tickets.index', compact('tickets', 'q', 'status'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('user', 'messages.user', 'messages.replyTo.user');
        
        // Load user's active services
        $akunServices = AkunService::with('service')->where('user_id', $ticket->user_id)->get();
        
        // Load plans for those services
        $serviceIds = $akunServices->pluck('service_id')->unique();
        $plans = ServicePlan::whereIn('service_id', $serviceIds)->get();

        return view('admin.tickets.show', compact('ticket', 'akunServices', 'plans'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'reply_to_id' => 'nullable|exists:ticket_messages,id',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('tickets', 'public');
        }

        // Create message
        TicketMessage::create([
            'id' => Str::uuid(),
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(), // Admin's user ID
            'reply_to_id' => $request->reply_to_id,
            'message' => $request->message,
            'attachment_path' => $attachmentPath,
        ]);

        // Update ticket status
        $ticket->update(['status' => 'answered']);

        // Send notification to user
        $notif = Notification::create([
            'id'         => Str::uuid(),
            'user_id'    => $ticket->user_id,
            'title'      => __('Ticket Answered'),
            'message'    => __('Your ticket ":subject" has been answered by support.', ['subject' => $ticket->subject]),
            'type'       => 'info',
            'action_url' => route('client.tickets.show', $ticket->id),
            'read'       => false,
        ]);

        event(new \App\Events\TicketNotificationEvent($notif, $ticket->user_id));

        return back()->with('success', __('Reply sent and notification triggered.'));
    }

    public function extend(Request $request, Ticket $ticket, PaymentGatewayInterface $paymentGateway)
    {
        $request->validate([
            'akun_service_id' => 'required|exists:akun_services,id',
            'service_plan_id' => 'required|exists:service_plans,id',
        ]);

        $akunService = AkunService::find($request->akun_service_id);
        $plan = ServicePlan::find($request->service_plan_id);

        if ($akunService->user_id !== $ticket->user_id) {
            return back()->with('error', __('This service does not belong to the ticket creator.'));
        }

        if ($plan->service_id !== $akunService->service_id) {
            return back()->with('error', __('Selected plan does not match the service.'));
        }

        // Calculate price and tax
        $subtotal = $plan->price;
        $ppn = $subtotal * 0.11;
        $total = $subtotal + $ppn;

        // Create Transaction (Invoice)
        $transaction = Transaction::create([
            'id' => Str::uuid(),
            'order_id' => 'EXT-' . time() . '-' . Str::random(8),
            'user_id' => $ticket->user_id,
            'type' => 'extension', // Mark as extension
            'akun_service_id' => $akunService->id, // Link to the service to extend
            'subtotal' => $subtotal,
            'ppn' => $ppn,
            'total' => $total,
            'final_amount' => $total,
            'status' => 'pending',
        ]);

        // Create Transaction Item
        TransactionItem::create([
            'transaction_id' => $transaction->id,
            'service_id' => $akunService->service_id,
            'service_plan_id' => $plan->id,
            'price' => $plan->price,
        ]);

        // Get Snap Token for payment
        $itemDetails = [
            [
                'id' => (string) $akunService->service_id,
                'price' => (int) $plan->price,
                'quantity' => 1,
                'name' => ($akunService->service->name ?? 'Service') . ' - ' . $plan->name . ' (Extension)',
            ],
            [
                'id' => 'PPN11',
                'price' => (int) $ppn,
                'quantity' => 1,
                'name' => 'PPN 11%',
            ]
        ];

        try {
            $transaction->setRelation('user', $ticket->user);
            $paymentResponse = $paymentGateway->createTransaction($transaction, [
                'item_details' => $itemDetails,
            ]);
            $transaction->update(['snap_token' => $paymentResponse->token]);
        } catch (\Exception $e) {
            // Log error or handle it, but continue
        }

        // Create automatic reply with invoice info
        $message = __('I have approved your extension request for ":service". An invoice has been generated. Please complete the payment to extend your service.', [
            'service' => $akunService->service->name ?? 'Service',
        ]) . "\n\nLink: " . route('client.checkout.repay', $transaction->id);

        TicketMessage::create([
            'id' => Str::uuid(),
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $message,
        ]);

        $ticket->update(['status' => 'answered']);

        // Send notification
        Notification::create([
            'id'         => Str::uuid(),
            'user_id'    => $ticket->user_id,
            'title'      => __('Extension Approved'),
            'message'    => __('Your extension request has been approved. Please check your tickets to pay the invoice.'),
            'type'       => 'success',
            'action_url' => route('client.tickets.show', $ticket->id),
            'read'       => false,
        ]);

        return back()->with('success', __('Extension approved and invoice generated.'));
    }
}
