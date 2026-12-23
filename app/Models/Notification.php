<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Notification extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'action_url',
        'read',
    ];

    protected $casts = [
        'read' => 'boolean',
    ];

    protected $appends = [
        'target_url',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Smart target URL resolution with automatic fallback based on notification category.
     */
    public function getTargetUrlAttribute(): string
    {
        if (!empty($this->action_url)) {
            return $this->action_url;
        }

        $titleLower = mb_strtolower((string) $this->title);
        $messageLower = mb_strtolower((string) $this->message);
        $combined = $titleLower . ' ' . $messageLower;

        // 1. Legal / KYC Notifications
        if (str_contains($combined, 'legalitas') || str_contains($combined, 'kyc') || str_contains($combined, 'ktp') || str_contains($combined, 'verifikasi dokumen')) {
            // If it's a submission notification meant for superadmin/admin
            if (str_contains($combined, 'pengajuan verifikasi') || str_contains($combined, 'permohonan perubahan')) {
                if (auth()->check() && auth()->user()->role === 'superadmin') {
                    return route('admin.legal-verifications.index');
                }
            }
            return route('profile.edit', ['tab' => 'legal']) . '#legal-verification';
        }

        // 2. Support Ticket Notifications
        if (str_contains($combined, 'tiket') || str_contains($combined, 'ticket')) {
            if (auth()->check() && auth()->user()->role === 'superadmin') {
                return route('admin.tickets.index');
            }
            return route('client.tickets.index');
        }

        // 3. Billing & Transactions
        if (str_contains($combined, 'pembayaran') || str_contains($combined, 'transaksi') || str_contains($combined, 'payment')) {
            return route('client.transactions.index');
        }

        // 4. Default: User Notification History Page
        return route('client.notifications.index');
    }
}
