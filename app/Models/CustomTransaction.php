<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CustomTransaction extends Model
{
    use HasUuids;

    protected $fillable = [
        'code',
        'created_by',
        'assigned_user_id',
        'title',
        'category',
        'description',
        'line_items',
        'amount',
        'include_ppn',
        'requires_login',
        'allow_credit_balance',
        'collect_customer_notes',
        'max_uses',
        'uses_count',
        'is_active',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'line_items' => 'array',
            'amount' => 'decimal:2',
            'include_ppn' => 'boolean',
            'requires_login' => 'boolean',
            'allow_credit_balance' => 'boolean',
            'collect_customer_notes' => 'boolean',
            'is_active' => 'boolean',
            'expires_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class, 'custom_transaction_id');
    }

    public function ppnAmount(): float
    {
        return $this->include_ppn ? round((float) $this->amount * 0.11, 2) : 0.0;
    }

    public function totalAmount(): float
    {
        return round((float) $this->amount + $this->ppnAmount(), 2);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isQuotaReached(): bool
    {
        return $this->max_uses !== null && $this->uses_count >= $this->max_uses;
    }

    public function isPayable(): bool
    {
        return $this->is_active && !$this->isExpired() && !$this->isQuotaReached();
    }

    public function categoryLabel(): string
    {
        return match ($this->category) {
            'service' => __('Jasa / Layanan'),
            'consultation' => __('Konsultasi'),
            'development' => __('Pengembangan Sistem'),
            'maintenance' => __('Maintenance & Support'),
            default => __('Lainnya'),
        };
    }

    public function publicUrl(): string
    {
        return route('custom-payment.show', $this->code);
    }
}
