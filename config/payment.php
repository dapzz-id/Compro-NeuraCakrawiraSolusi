<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway Driver
    |--------------------------------------------------------------------------
    |
    | Supported drivers: "duitku", "midtrans", "fluxpay"
    |
    */
    'default' => match (strtolower((string) env('PAYMENT_GATEWAY_DRIVER', 'duitku'))) {
        'flupay' => 'fluxpay',
        default => strtolower((string) env('PAYMENT_GATEWAY_DRIVER', 'duitku')),
    },

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways Configuration
    |--------------------------------------------------------------------------
    */
    'drivers' => [
        'duitku' => [
            'merchant_code' => env('DUITKU_MERCHANT_CODE', 'D12345'),
            'api_key' => env('DUITKU_API_KEY', 'duitku_sandbox_api_key'),
            'env' => (
                filter_var(env('DUITKU_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                in_array(strtolower((string) env('DUITKU_ENV', env('DUITKU_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ) ? 'production' : 'sandbox',
            'is_production' => (
                filter_var(env('DUITKU_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                in_array(strtolower((string) env('DUITKU_ENV', env('DUITKU_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ),
            'sandbox_base_url' => env('DUITKU_SANDBOX_BASE_URL', 'https://sandbox.duitku.com/webapi'),
            'production_base_url' => env('DUITKU_PRODUCTION_BASE_URL', 'https://passport.duitku.com/webapi'),
            'sandbox_pop_url' => env('DUITKU_SANDBOX_POP_URL', 'https://api-sandbox.duitku.com'),
            'production_pop_url' => env('DUITKU_PRODUCTION_POP_URL', 'https://api-prod.duitku.com'),
            'callback_url' => env('DUITKU_CALLBACK_URL', null),
            'return_url' => env('DUITKU_RETURN_URL', null),
            'expiry_period' => env('DUITKU_EXPIRY_PERIOD', 1440),
        ],

        'midtrans' => [
            'server_key' => env('MIDTRANS_SERVER_KEY', ''),
            'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
            'is_production' => (
                filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                in_array(strtolower((string) env('MIDTRANS_ENV', env('MIDTRANS_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ),
            'env' => (
                filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                in_array(strtolower((string) env('MIDTRANS_ENV', env('MIDTRANS_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ) ? 'production' : 'sandbox',
            'is_sanitized' => filter_var(env('MIDTRANS_IS_SANITIZED', true), FILTER_VALIDATE_BOOLEAN),
            'is_3ds' => filter_var(env('MIDTRANS_IS_3DS', true), FILTER_VALIDATE_BOOLEAN),
        ],

        'fluxpay' => [
            'project_slug' => env('FLUXPAY_PROJECT_SLUG', env('FLUXPAY_SLUG', '')),
            'api_key' => env('FLUXPAY_API_KEY', ''),
            'base_url' => env('FLUXPAY_BASE_URL', 'https://api.fluxpay.id/v1'),
            'is_production' => (
                filter_var(env('FLUXPAY_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                str_starts_with((string) env('FLUXPAY_API_KEY', ''), 'fp_live_') ||
                in_array(strtolower((string) env('FLUXPAY_ENV', env('FLUXPAY_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ),
            'env' => (
                filter_var(env('FLUXPAY_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN) ||
                str_starts_with((string) env('FLUXPAY_API_KEY', ''), 'fp_live_') ||
                in_array(strtolower((string) env('FLUXPAY_ENV', env('FLUXPAY_MODE', 'sandbox'))), ['production', 'prod', 'live'], true)
            ) ? 'production' : 'sandbox',
            'return_url' => env('FLUXPAY_RETURN_URL', null),
            'cancel_url' => env('FLUXPAY_CANCEL_URL', null),
            'methods' => array_values(array_filter(array_map('trim', explode(',', (string) env('FLUXPAY_METHODS', ''))))),
            'webhook_tolerance' => (int) env('FLUXPAY_WEBHOOK_TOLERANCE', 300),
        ],
    ],
];
