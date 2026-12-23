<?php

use App\Support\LocaleHelper;

if (!function_exists('locale_num')) {
    /**
     * Format number according to current locale (Hanzi for zh_CN, Kanji for ja, Arabic for en/id).
     */
    function locale_num(int|float|string|null $number, ?string $locale = null): string
    {
        return LocaleHelper::formatNumber($number, $locale);
    }
}

if (!function_exists('mask_nik')) {
    function mask_nik(?string $nik): string
    {
        return \App\Support\PiiHelper::maskNik($nik);
    }
}

if (!function_exists('mask_npwp')) {
    function mask_npwp(?string $npwp): string
    {
        return \App\Support\PiiHelper::maskNpwp($npwp);
    }
}

if (!function_exists('mask_nib')) {
    function mask_nib(?string $nib): string
    {
        return \App\Support\PiiHelper::maskNib($nib);
    }
}
