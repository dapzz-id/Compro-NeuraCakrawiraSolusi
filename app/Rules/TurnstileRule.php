<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TurnstileRule implements ValidationRule
{
    protected static array $verifiedTokens = [];

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $secretKey = config('services.turnstile.secret_key');
        $failOpen = (bool) config('services.turnstile.fail_open', false);

        // Allow bypassing if secret key is not configured or in explicit test fail-open mode
        if (empty($secretKey)) {
            if ($failOpen || app()->environment(['local', 'testing'])) {
                return;
            }

            $fail(__('Sistem verifikasi keamanan belum dikonfigurasi.'));
            return;
        }

        // Allow sandbox / dev bypass token in local or testing environments
        if ($value === 'local-dev-bypass-token' && app()->environment(['local', 'testing'])) {
            return;
        }

        if (empty($value) || !is_string($value)) {
            $fail(__('Token verifikasi Cloudflare Turnstile wajib diisi.'));
            return;
        }

        // Return immediately if token was already evaluated in current request lifecycle
        if (isset(self::$verifiedTokens[$value])) {
            if (!self::$verifiedTokens[$value]['success']) {
                $fail(self::$verifiedTokens[$value]['message']);
            }
            return;
        }

        try {
            $response = Http::asForm()
                ->timeout(5)
                ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                    'secret' => $secretKey,
                    'response' => $value,
                    'remoteip' => request()->ip(),
                ]);

            if ($response->successful()) {
                $data = $response->json();
                if (!($data['success'] ?? false)) {
                    Log::warning('Cloudflare Turnstile verification rejected token.', [
                        'ip' => request()->ip(),
                        'error_codes' => $data['error-codes'] ?? [],
                    ]);

                    $msg = __('Verifikasi keamanan anti-bot gagal. Silakan muat ulang dan coba lagi.');
                    self::$verifiedTokens[$value] = ['success' => false, 'message' => $msg];
                    $fail($msg);
                    return;
                }

                self::$verifiedTokens[$value] = ['success' => true];
            } else {
                Log::warning('Cloudflare Turnstile endpoint returned non-200 status: ' . $response->status());

                if (!$failOpen) {
                    $fail(__('Layanan verifikasi bot sedang mengalami gangguan. Silakan coba lagi.'));
                }
            }
        } catch (\Throwable $e) {
            Log::error('Cloudflare Turnstile API network exception: ' . $e->getMessage());

            if (!$failOpen) {
                $fail(__('Verifikasi bot gagal akibat kendala jaringan. Silakan coba lagi.'));
            }
        }
    }
}
