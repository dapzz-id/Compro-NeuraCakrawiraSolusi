<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Update kurs USD → IDR setiap hari
Schedule::call(function () {
    app(\App\Services\CurrencyService::class)->updateUsdToIdrRate();
})->daily();

// Proses queue jobs (payment-processing diprioritaskan, lalu default) — shared hosting fallback
// Schedule::command('queue:work --stop-when-empty --queue=payment-processing,default')
//     ->everyMinute()
//     ->withoutOverlapping();

// Kirim notifikasi ke user yang servicenya hampir expired (≤5 hari)
Schedule::command('app:check-expiring-services')
    ->daily()
    ->withoutOverlapping();

// Expire transaksi pending yang sudah > 24 jam (fallback jika webhook gagal)
Schedule::command('transactions:expire')
    ->hourly()
    ->withoutOverlapping();

// Tandai user_subscriptions sebagai expired jika expires_at sudah lewat
Schedule::command('subscriptions:expire')
    ->everyMinute()
    ->withoutOverlapping();
