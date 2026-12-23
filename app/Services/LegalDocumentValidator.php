<?php

namespace App\Services;

class LegalDocumentValidator
{
    /**
     * Get document length constraints based on current or specified locale.
     */
    public static function getConstraints(?string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();

        return match ($locale) {
            'id' => [
                'nik_min' => 16,
                'nik_max' => 16,
                'nib_min' => 13,
                'nib_max' => 13,
                'npwp_min' => 15,
                'npwp_max' => 20,
                'nik_regex' => '/^[0-9]{16}$/',
                'nib_regex' => '/^[0-9]{13}$/',
                'npwp_regex' => '/^[0-9.\-]+$/',
            ],
            'zh_CN' => [
                'nik_min' => 18,
                'nik_max' => 18,
                'nib_min' => 18,
                'nib_max' => 18,
                'npwp_min' => 15,
                'npwp_max' => 20,
                'nik_regex' => '/^[0-9]{17}[0-9Xx]$/',
                'nib_regex' => '/^[0-9A-Za-z]{18}$/',
                'npwp_regex' => '/^[0-9A-Za-z]{15,20}$/',
            ],
            'ja' => [
                'nik_min' => 12,
                'nik_max' => 12,
                'nib_min' => 13,
                'nib_max' => 13,
                'npwp_min' => 12,
                'npwp_max' => 16,
                'nik_regex' => '/^[0-9]{12}$/',
                'nib_regex' => '/^[0-9]{13}$/',
                'npwp_regex' => '/^[0-9A-Za-z]{12,16}$/',
            ],
            default => [
                'nik_min' => 8,
                'nik_max' => 20,
                'nib_min' => 8,
                'nib_max' => 20,
                'npwp_min' => 8,
                'npwp_max' => 20,
                'nik_regex' => null,
                'nib_regex' => null,
                'npwp_regex' => null,
            ],
        };
    }
}
