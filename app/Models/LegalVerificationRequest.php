<?php

namespace App\Models;

use App\Casts\GracefulEncrypted;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Support\Str;

class LegalVerificationRequest extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'user_id',
        'type',
        'country',
        'ticket_no',
        'legal_name',
        'legal_address',
        'ktp_photo_path',
        'nib_photo_path',
        'npwp_photo_path',
        'nik',
        'nib',
        'npwp',
        'reason',
        'status',
        'admin_id',
        'rejection_reason',
        'submitted_at',
        'reviewed_at',
    ];

    protected static function booted(): void
    {
        static::creating(function ($request) {
            if (!$request->ticket_no) {
                $request->ticket_no = 'KYC-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            }
        });
    }

    protected function casts(): array
    {
        return [
            'legal_name' => GracefulEncrypted::class,
            'legal_address' => GracefulEncrypted::class,
            'nik' => GracefulEncrypted::class,
            'nib' => GracefulEncrypted::class,
            'npwp' => GracefulEncrypted::class,
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }
}
