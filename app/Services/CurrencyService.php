<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class CurrencyService
{
    public function getUsdToIdrRate()
    {
        return Cache::remember('usd_to_idr_rate', 86400, function () {
            return $this->updateUsdToIdrRate() ?? 15500;
        });
    }

    public function updateUsdToIdrRate()
    {
        try {
            $response = Http::get('https://api.exchangerate-api.com/v4/latest/USD');
            if ($response->successful()) {
                $data = $response->json();
                $rate = $data['rates']['IDR'] ?? 15500;
                Cache::put('usd_to_idr_rate', $rate, 86400); // Store for 24 hours
                return $rate;
            }
        } catch (\Exception $e) {
            // Log error or handle it
        }
        
        return null;
    }
}
