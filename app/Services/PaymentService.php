<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentService
{
    public function __construct()
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', true);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function getSnapToken(array $params)
    {
        return Snap::getSnapToken($params);
    }

    public function getNotification()
    {
        try {
            return new Notification();
        } catch (\Exception $e) {
            return null;
        }
    }
}
