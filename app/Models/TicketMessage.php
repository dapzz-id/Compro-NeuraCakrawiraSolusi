<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class TicketMessage extends Model
{
    use HasUuids;
    protected $fillable = ['ticket_id', 'user_id', 'reply_to_id', 'message', 'attachment_path'];

    public function replyTo()
    {
        return $this->belongsTo(TicketMessage::class, 'reply_to_id');
    }

    public function ticket()
    {
        return $this->belongsTo(Ticket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
