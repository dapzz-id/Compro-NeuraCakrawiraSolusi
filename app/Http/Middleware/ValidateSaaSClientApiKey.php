<?php

namespace App\Http\Middleware;

use App\Models\SaaSClient;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateSaaSClientApiKey
{
    /**
     * Handle an incoming request from an external SaaS application.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Extract API key from header X-SaaS-Key or Authorization Bearer
        $apiKey = $request->header('X-SaaS-Key') ?? $request->bearerToken();

        if (empty($apiKey)) {
            return response()->json([
                'success' => false,
                'code'    => 'SAAS_KEY_MISSING',
                'message' => __('Header otentikasi X-SaaS-Key diperlukan untuk mengakses endpoint ini.'),
            ], Response::HTTP_UNAUTHORIZED);
        }

        $keyHash = SaaSClient::hashKey($apiKey);

        $client = SaaSClient::where('api_key_hash', $keyHash)
            ->where('is_active', true)
            ->first();

        if (!$client) {
            return response()->json([
                'success' => false,
                'code'    => 'SAAS_KEY_INVALID',
                'message' => __('Kredensial API SaaS tidak sah atau telah dinonaktifkan.'),
            ], Response::HTTP_UNAUTHORIZED);
        }

        // IP Whitelist Check
        if (!$client->isIpWhitelisted($request->ip())) {
            return response()->json([
                'success' => false,
                'code'    => 'IP_NOT_WHITELISTED',
                'message' => __('Akses ditolak: Alamat IP :ip tidak diizinkan mengakses layanan ini.', ['ip' => $request->ip()]),
            ], Response::HTTP_FORBIDDEN);
        }

        // Update last used timestamp
        $client->updateQuietly(['last_used_at' => now()]);

        // Inject verified client into request attributes
        $request->attributes->set('saas_client', $client);

        return $next($request);
    }
}
