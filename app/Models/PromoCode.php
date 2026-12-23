<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class PromoCode extends Model
{
    use HasUuids;

    protected $fillable = [
        'code',
        'discount_amount',
        'discount_percent',
        'start_date',
        'end_date',
        'max_uses',
        'uses',
        'code_hash',
        'service_id',
    ];

    protected $casts = [
        'code' => 'encrypted',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($promoCode) {
            $promoCode->code_hash = hash('sha256', strtoupper($promoCode->code));
        });

        static::updating(function ($promoCode) {
            if ($promoCode->isDirty('code')) {
                $promoCode->code_hash = hash('sha256', strtoupper($promoCode->code));
            }
        });
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function isValid($cartItems = null)
    {
        $now = now();
        if ($this->start_date > $now || $this->end_date < $now) {
            return false;
        }

        if ($this->max_uses !== null && $this->uses >= $this->max_uses) {
            return false;
        }

        if ($this->service_id && $cartItems) {
            $hasService = $cartItems->contains(function($item) {
                return $item->servicePlan->service_id == $this->service_id;
            });
            if (!$hasService) {
                return false;
            }
        }

        return true;
    }
}
