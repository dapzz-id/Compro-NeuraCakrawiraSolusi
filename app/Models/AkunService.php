<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AkunService extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id', 'transaction_id', 'service_id', 'service_plan_id',
        'username', 'password', 'status', 'active_until', 'affiliate_id',
    ];

    protected $casts = ['active_until' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function servicePlan()
    {
        return $this->belongsTo(ServicePlan::class);
    }

    public function affiliate()
    {
        return $this->belongsTo(User::class, 'affiliate_id');
    }

    /**
     * All transactions (purchases, renewals, upgrades) linked to this service.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'akun_service_id');
    }
}

