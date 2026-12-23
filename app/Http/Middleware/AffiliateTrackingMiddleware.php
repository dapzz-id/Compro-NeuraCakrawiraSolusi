<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AffiliateTrackingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->has('ref')) {
            $referralCode = $request->query('ref');
            // Validasi apakah referral_code ada di tabel users
            if (\App\Models\User::where('referral_code', $referralCode)->exists()) {
                // Set cookie for 14 days (14 * 24 * 60 = 20160 minutes)
                // 14 days is ideal for B2B IT services — enough time for business decisions
                return $response->cookie('affiliate_code', $referralCode, 20160);
            }
        }

        return $response;
    }
}
