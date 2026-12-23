<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Ledger extends Model
{
    use HasUuids;
    protected $fillable = [
        'user_id', 
        'type', 
        'amount', 
        'balance_before', 
        'balance_after', 
        'description', 
        'previous_hash', 
        'hash'
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'encrypted',
            'balance_before' => 'encrypted',
            'balance_after' => 'encrypted',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
