<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentWebhookController;
use App\Http\Controllers\MidtransWebhookController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Enterprise Payment Gateway Webhook Endpoint
Route::post('/payment/webhook/{gateway?}', [PaymentWebhookController::class, 'handle'])->name('payment.webhook');

// Legacy & alias webhook routes preserved for backward compatibility
Route::post('/midtrans-callback', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'midtrans');
});
Route::post('/midtrans/webhook', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'midtrans');
});
Route::post('/duitku-callback', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'duitku');
});
Route::post('/duitku/webhook', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'duitku');
});
Route::post('/fluxpay-callback', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'fluxpay');
});
Route::post('/fluxpay/webhook', function (Request $request, PaymentWebhookController $controller) {
    return $controller->handle($request, 'fluxpay');
});

// Multi-Tenant Isolated SaaS REST API Gateway
Route::prefix('v1/saas')->middleware('saas.key')->group(function () {
    Route::post('/verify-access', [\App\Http\Controllers\Api\SaaSController::class, 'verifyAccess'])->name('api.saas.verify-access');
    Route::post('/license-status', [\App\Http\Controllers\Api\SaaSController::class, 'licenseStatus'])->name('api.saas.license-status');
});
