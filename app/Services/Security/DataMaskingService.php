<?php

namespace App\Services\Security;

class DataMaskingService
{
    /**
     * Mask an email address (e.g. john.doe@example.com -> jo***e@example.com).
     */
    public static function maskEmail(?string $email): ?string
    {
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $email;
        }

        [$username, $domain] = explode('@', $email, 2);
        $len = strlen($username);

        if ($len <= 2) {
            $maskedUser = substr($username, 0, 1) . '*';
        } else {
            $maskedUser = substr($username, 0, 2) . str_repeat('*', max(1, $len - 3)) . substr($username, -1);
        }

        return $maskedUser . '@' . $domain;
    }

    /**
     * Mask a phone number (e.g. 08123456789 -> 0812****789).
     */
    public static function maskPhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $clean = preg_replace('/[^\d+]/', '', $phone);
        $len = strlen($clean);

        if ($len <= 6) {
            return str_repeat('*', $len);
        }

        return substr($clean, 0, 4) . str_repeat('*', max(2, $len - 7)) . substr($clean, -3);
    }

    /**
     * Mask a credit card or bank account number (e.g. 4111111111111234 -> 4111********1234).
     */
    public static function maskCard(?string $card): ?string
    {
        if (!$card) {
            return null;
        }

        $clean = preg_replace('/\D/', '', $card);
        $len = strlen($clean);

        if ($len <= 8) {
            return str_repeat('*', $len);
        }

        return substr($clean, 0, 4) . str_repeat('*', max(4, $len - 8)) . substr($clean, -4);
    }

    /**
     * Recursively sanitize payload arrays for compliant logging under UU PDP.
     */
    public static function sanitizePayload(array $payload): array
    {
        $sanitized = [];

        foreach ($payload as $key => $value) {
            $lowerKey = strtolower((string) $key);

            if (is_array($value)) {
                $sanitized[$key] = self::sanitizePayload($value);
                continue;
            }

            if (!is_string($value) && !is_numeric($value)) {
                $sanitized[$key] = $value;
                continue;
            }

            $stringValue = (string) $value;

            // 1. Full Redaction Keys
            if (str_contains($lowerKey, 'password') ||
                str_contains($lowerKey, 'secret') ||
                str_contains($lowerKey, 'api_key') ||
                str_contains($lowerKey, 'server_key') ||
                str_contains($lowerKey, 'signature') ||
                str_contains($lowerKey, 'token')) {
                $sanitized[$key] = '[REDACTED]';
                continue;
            }

            // 2. Email Keys
            if (str_contains($lowerKey, 'email')) {
                $sanitized[$key] = self::maskEmail($stringValue);
                continue;
            }

            // 3. Phone Keys
            if (str_contains($lowerKey, 'phone')) {
                $sanitized[$key] = self::maskPhone($stringValue);
                continue;
            }

            // 4. Card / Account / Identification Keys
            if (str_contains($lowerKey, 'card') ||
                str_contains($lowerKey, 'account') ||
                str_contains($lowerKey, 'nik') ||
                str_contains($lowerKey, 'npwp') ||
                str_contains($lowerKey, 'va_number')) {
                $sanitized[$key] = self::maskCard($stringValue);
                continue;
            }

            $sanitized[$key] = $value;
        }

        return $sanitized;
    }
}
