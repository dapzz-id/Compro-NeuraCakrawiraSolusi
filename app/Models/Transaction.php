<?php

namespace App\Models;

use App\Casts\GracefulEncrypted;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Transaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'order_id',
        'user_id',
        'type',
        'akun_service_id',
        'custom_transaction_id',
        'public_access_token',
        'payment_url',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_notes',
        'subtotal',
        'ppn',
        'total',
        'credit_used',
        'final_amount',
        'status',
        'snap_token',
        'payment_type',
        'promo_code_id',
    ];

    protected function casts(): array
    {
        return [
            'customer_phone' => GracefulEncrypted::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function promoCode(): BelongsTo
    {
        return $this->belongsTo(PromoCode::class);
    }

    public function customTransaction(): BelongsTo
    {
        return $this->belongsTo(CustomTransaction::class, 'custom_transaction_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function payerName(): string
    {
        return $this->user?->name ?? $this->customer_name ?? __('Guest');
    }

    public function payerEmail(): string
    {
        return $this->user?->email ?? $this->customer_email ?? 'N/A';
    }
}
