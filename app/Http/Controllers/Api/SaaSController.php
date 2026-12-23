<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\Response;

class SaaSController extends Controller
{
    /**
     * Endpoint 1: Verify user authentication and SaaS subscription access rights.
     * POST /api/v1/saas/verify-access
     */
    public function verifyAccess(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'        => ['required', 'string', 'email'],
            'password'     => ['nullable', 'string'],
            'service_slug' => ['required', 'string'],
        ]);

        $saasClient = $request->attributes->get('saas_client');
        $serviceSlug = $validated['service_slug'];

        // If the SaaS client is restricted to a specific service, verify match
        if ($saasClient && $saasClient->service_slug && $saasClient->service_slug !== '*' && $saasClient->service_slug !== $serviceSlug) {
            return response()->json([
                'success' => false,
                'code'    => 'SERVICE_MISMATCH',
                'message' => __('Kunci API tidak memiliki otorisasi untuk layanan :slug.', ['slug' => $serviceSlug]),
            ], Response::HTTP_FORBIDDEN);
        }

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'code'    => 'USER_NOT_FOUND',
                'message' => __('Akun pengguna dengan email tersebut tidak ditemukan.'),
            ], Response::HTTP_NOT_FOUND);
        }

        // Verify password if provided
        if (!empty($validated['password'])) {
            if (!Hash::check($validated['password'], $user->password)) {
                return response()->json([
                    'success' => false,
                    'code'    => 'INVALID_CREDENTIALS',
                    'message' => __('Email atau kata sandi tidak sesuai.'),
                ], Response::HTTP_UNAUTHORIZED);
            }
        }

        // Check account activation
        if (!$user->is_active) {
            return response()->json([
                'success' => false,
                'code'    => 'ACCOUNT_SUSPENDED',
                'message' => __('Akun pengguna dinonaktifkan oleh administrator.'),
            ], Response::HTTP_FORBIDDEN);
        }

        // Check user subscription for the target SaaS service
        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('service_slug', $serviceSlug)
            ->latest('expires_at')
            ->first();

        $renewalUrl = url('/client/services');

        if (!$subscription || $subscription->isExpired() || $subscription->status !== 'active') {
            return response()->json([
                'success' => false,
                'code'    => 'SUBSCRIPTION_EXPIRED',
                'message' => __('Masa langganan telah berakhir atau belum aktif. Akses aplikasi dinonaktifkan.'),
                'data'    => [
                    'user' => [
                        'id'              => $user->id,
                        'name'            => $user->name,
                        'email'           => $user->email,
                        'is_active'       => (bool) $user->is_active,
                        'is_kyc_verified' => !empty($user->nik),
                    ],
                    'service_slug'   => $serviceSlug,
                    'is_accessible'  => false,
                    'status'         => $subscription ? $subscription->status : 'none',
                    'expires_at'     => $subscription?->expires_at?->toIso8601String(),
                    'days_remaining' => 0,
                    'is_expired'     => true,
                    'renewal_url'    => $renewalUrl,
                ],
            ], Response::HTTP_OK);
        }

        return response()->json([
            'success' => true,
            'message' => __('Otentikasi dan hak akses langganan SaaS berhasil diverifikasi.'),
            'data'    => [
                'user' => [
                    'id'              => $user->id,
                    'name'            => $user->name,
                    'email'           => $user->email,
                    'is_active'       => (bool) $user->is_active,
                    'is_kyc_verified' => !empty($user->nik),
                ],
                'service_slug'   => $serviceSlug,
                'is_accessible'  => true,
                'status'         => 'active',
                'starts_at'      => $subscription->starts_at?->toIso8601String(),
                'expires_at'     => $subscription->expires_at?->toIso8601String(),
                'days_remaining' => $subscription->daysRemaining(),
                'is_expired'     => false,
                'requires_kyc'   => empty($user->nik),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Endpoint 2: Periodic license heartbeat and status inspection.
     * POST /api/v1/saas/license-status
     */
    public function licenseStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email'        => ['required', 'string', 'email'],
            'service_slug' => ['required', 'string'],
        ]);

        $saasClient = $request->attributes->get('saas_client');
        $serviceSlug = $validated['service_slug'];

        if ($saasClient && $saasClient->service_slug && $saasClient->service_slug !== '*' && $saasClient->service_slug !== $serviceSlug) {
            return response()->json([
                'success' => false,
                'code'    => 'SERVICE_MISMATCH',
                'message' => __('Kunci API tidak memiliki otorisasi untuk layanan :slug.', ['slug' => $serviceSlug]),
            ], Response::HTTP_FORBIDDEN);
        }

        $user = User::where('email', $validated['email'])->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'code'    => 'USER_NOT_FOUND',
                'message' => __('Pengguna tidak ditemukan.'),
            ], Response::HTTP_NOT_FOUND);
        }

        $subscription = UserSubscription::where('user_id', $user->id)
            ->where('service_slug', $serviceSlug)
            ->latest('expires_at')
            ->first();

        $renewalUrl = url('/client/services');

        if (!$subscription || $subscription->isExpired() || $subscription->status !== 'active') {
            return response()->json([
                'success' => false,
                'code'    => 'SUBSCRIPTION_EXPIRED',
                'message' => __('Masa langganan telah berakhir. Akses aplikasi dinonaktifkan.'),
                'data'    => [
                    'service_slug'   => $serviceSlug,
                    'is_accessible'  => false,
                    'status'         => $subscription ? $subscription->status : 'none',
                    'expires_at'     => $subscription?->expires_at?->toIso8601String(),
                    'days_remaining' => 0,
                    'is_expired'     => true,
                    'renewal_url'    => $renewalUrl,
                ],
            ], Response::HTTP_OK);
        }

        return response()->json([
            'success' => true,
            'message' => __('Status lisensi berhasil dicek.'),
            'data'    => [
                'service_slug'   => $serviceSlug,
                'is_accessible'  => true,
                'status'         => 'active',
                'starts_at'      => $subscription->starts_at?->toIso8601String(),
                'expires_at'     => $subscription->expires_at?->toIso8601String(),
                'days_remaining' => $subscription->daysRemaining(),
                'is_expired'     => false,
                'requires_kyc'   => empty($user->nik),
            ],
        ], Response::HTTP_OK);
    }
}
