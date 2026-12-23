<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class ServicePlan extends Model
{
    use HasUuids;
    protected $fillable = ['service_id', 'name', 'price', 'duration_months', 'currency', 'features'];
    protected $casts = ['features' => 'json'];

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function getPriceInIdrAttribute()
    {
        if ($this->currency === 'USD') {
            $rate = app(\App\Services\CurrencyService::class)->getUsdToIdrRate();
            return $this->price * $rate;
        }
        return $this->price;
    }
}
