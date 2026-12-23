<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use App\Casts\GracefulEncrypted;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasUuids;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'credit_balance',
        'referral_code',
        'commission_balance',
        'is_active',
        'address',
        'country',
        'nik',
        'nib',
        'npwp',
        'legal_name',
        'legal_address',
        'ktp_photo_path',
        'nib_photo_path',
        'npwp_photo_path',
        'legal_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected static function booted()
    {
        static::creating(function ($user) {
            if (!$user->referral_code) {
                $user->referral_code = 'NS-' . strtoupper(Str::random(8));
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'credit_balance' => 'encrypted',
            'commission_balance' => 'encrypted',
            'nik' => GracefulEncrypted::class,
            'nib' => GracefulEncrypted::class,
            'npwp' => GracefulEncrypted::class,
            'address' => GracefulEncrypted::class,
            'phone' => GracefulEncrypted::class,
            'legal_name' => GracefulEncrypted::class,
            'legal_address' => GracefulEncrypted::class,
            'legal_verified_at' => 'datetime',
        ];
    }

    /**
     * Anonymize user PII under UU No. 27/2022 (Right to Erasure)
     * without compromising ledger auditability or cryptographic hash chains.
     */
    public function anonymize(): void
    {
        $anonymousId = 'ANON-' . substr((string) $this->id, 0, 8);

        $this->update([
            'name' => 'Anonymized User (' . $anonymousId . ')',
            'email' => 'deleted_' . $this->id . '@anonymized.local',
            'phone' => null,
            'address' => null,
            'nik' => null,
            'nib' => null,
            'npwp' => null,
            'is_active' => false,
        ]);
    }

    public function creditBalance(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: function ($value) {
                $lastLedger = Ledger::where('user_id', $this->id)
                    ->where('type', 'credit')
                    ->orderBy('created_at', 'desc')
                    ->orderBy('id', 'desc')
                    ->first();
                if ($lastLedger) {
                    $secret = env('LEDGER_SECRET', 'fallback_secret');
                    $dataToHash = $lastLedger->user_id . $lastLedger->type . $lastLedger->amount . $lastLedger->balance_before . $lastLedger->balance_after . $lastLedger->description . $lastLedger->previous_hash . $secret;
                    $calculatedHash = hash('sha256', $dataToHash);
                    
                    if ($lastLedger->hash !== $calculatedHash) {
                        return 0; // Blockchain validation failed, return 0
                    }
                    return $lastLedger->balance_after;
                }
                return 0;
            }
        );
    }

    public function commissionBalance(): \Illuminate\Database\Eloquent\Casts\Attribute
    {
        return \Illuminate\Database\Eloquent\Casts\Attribute::make(
            get: function ($value) {
                $lastLedger = Ledger::where('user_id', $this->id)
                    ->where('type', 'commission')
                    ->orderBy('created_at', 'desc')
                    ->orderBy('id', 'desc')
                    ->first();
                if ($lastLedger) {
                    $secret = env('LEDGER_SECRET', 'fallback_secret');
                    $dataToHash = $lastLedger->user_id . $lastLedger->type . $lastLedger->amount . $lastLedger->balance_before . $lastLedger->balance_after . $lastLedger->description . $lastLedger->previous_hash . $secret;
                    $calculatedHash = hash('sha256', $dataToHash);
                    
                    if ($lastLedger->hash !== $calculatedHash) {
                        return 0; // Blockchain validation failed, return 0
                    }
                    return $lastLedger->balance_after;
                }
                return 0;
            }
        );
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function referredBy()
    {
        return $this->hasOne(Referral::class, 'referred_id');
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function ledgers()
    {
        return $this->hasMany(Ledger::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'akun_services')
                    ->withPivot(['id', 'transaction_id', 'service_plan_id', 'username', 'password', 'status', 'active_until'])
                    ->withTimestamps();
    }

    public function legalVerificationRequests()
    {
        return $this->hasMany(LegalVerificationRequest::class);
    }

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    /**
     * Send the email verification notification.
     *
     * @return void
     */
    public function sendEmailVerificationNotification()
    {
        $this->notify((new \App\Notifications\CustomVerifyEmail)->locale(app()->getLocale()));
    }

    /**
     * Determine if a superadmin is allowed to view a specific decrypted official document
     * based on whether the user has purchased a service that officially requires it.
     */
    public function allowedToReadDocument(string $documentType): bool
    {
        // Load services relationship if not loaded to prevent N+1 queries
        if (!$this->relationLoaded('services')) {
            $this->load('services');
        }

        foreach ($this->services as $service) {
            $docs = $service->required_documents ?? [];
            if (in_array(strtolower($documentType), array_map('strtolower', $docs))) {
                return true;
            }
        }

        return false;
    }
}
