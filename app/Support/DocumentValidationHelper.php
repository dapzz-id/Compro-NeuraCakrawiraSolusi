<?php

namespace App\Support;

class DocumentValidationHelper
{
    /**
     * Map country code to locale and display name.
     */
    public static function supportedCountries(): array
    {
        return [
            'ID' => [
                'name'      => 'Indonesia (KTP, NIB, NPWP)',
                'id_name'   => 'NIK / KTP',
                'nib_name'  => 'NIB (Nomor Induk Berusaha)',
                'npwp_name' => 'NPWP (Nomor Pokok Wajib Pajak)',
                'id_len'    => 16,
                'nib_len'   => 13,
                'npwp_len'  => '15 / 16',
                'id_hint'   => '16 digit angka NIK resmi',
                'nib_hint'  => '13 digit angka NIB resmi',
                'npwp_hint' => '15 atau 16 digit angka (contoh: 01.234.567.8-012.000)',
            ],
            'JP' => [
                'name'      => '日本 / Japan (マイナンバー, 法人番号, インボイス番号)',
                'id_name'   => 'マイナンバー (個人番号)',
                'nib_name'  => '法人番号 (Corporate Number)',
                'npwp_name' => 'インボイス登録番号 / 税務番号',
                'id_len'    => 12,
                'nib_len'   => 13,
                'npwp_len'  => '13 / 14',
                'id_hint'   => '12桁の半角数字',
                'nib_hint'  => '13桁の半角数字',
                'npwp_hint' => '13桁の数字またはT+13桁',
            ],
            'CN' => [
                'name'      => '中国 / China (身份证, 统一社会信用代码, 税号)',
                'id_name'   => '居民身份证号码 (Resident ID)',
                'nib_name'  => '统一社会信用代码 (USCC)',
                'npwp_name' => '纳税人识别号 (Tax ID)',
                'id_len'    => 18,
                'nib_len'   => 18,
                'npwp_len'  => '15 - 20',
                'id_hint'   => '18位字符（17位数字+末尾数字或X）',
                'nib_hint'  => '18位大写字母或数字代码',
                'npwp_hint' => '15至20位字符',
            ],
            'GLOBAL' => [
                'name'      => 'International / Other (National ID, Business No, Tax ID)',
                'id_name'   => 'National ID / SSN / Passport',
                'nib_name'  => 'Business Registration Number',
                'npwp_name' => 'Tax Identification Number (TIN / VAT)',
                'id_len'    => '9 - 20',
                'nib_len'   => '8 - 25',
                'npwp_len'  => '8 - 25',
                'id_hint'   => '9 to 20 alphanumeric characters',
                'nib_hint'  => '8 to 25 alphanumeric characters',
                'npwp_hint' => '8 to 25 alphanumeric characters',
            ],
        ];
    }

    /**
     * Resolve country code from locale if not explicitly specified.
     */
    public static function resolveCountry(?string $country = null, ?string $locale = null): string
    {
        if ($country && isset(self::supportedCountries()[$country])) {
            return $country;
        }

        $loc = $locale ?? app()->getLocale();
        return match ($loc) {
            'ja'    => 'JP',
            'zh_CN' => 'CN',
            'en'    => 'GLOBAL',
            default => 'ID',
        };
    }

    /**
     * Validate NIK / National Identity length and format.
     */
    public static function validateNik(?string $nik, string $country = 'ID'): bool
    {
        if (empty($nik)) {
            return false;
        }

        $clean = trim((string) $nik);

        return match ($country) {
            'ID'     => (bool) preg_match('/^[0-9]{16}$/', $clean),
            'JP'     => (bool) preg_match('/^[0-9]{12}$/', $clean),
            'CN'     => (bool) preg_match('/^[0-9]{17}[0-9Xx]$/', $clean),
            'GLOBAL' => (bool) preg_match('/^[A-Za-z0-9\-]{9,20}$/', $clean),
            default  => strlen($clean) >= 9 && strlen($clean) <= 20,
        };
    }

    /**
     * Validate NIB / Business Registration Number length and format.
     */
    public static function validateNib(?string $nib, string $country = 'ID'): bool
    {
        if (empty($nib)) {
            return true; // Optional field
        }

        $clean = trim((string) $nib);

        return match ($country) {
            'ID'     => (bool) preg_match('/^[0-9]{13}$/', $clean),
            'JP'     => (bool) preg_match('/^[0-9]{13}$/', $clean),
            'CN'     => (bool) preg_match('/^[0-9A-Za-z]{18}$/', $clean),
            'GLOBAL' => (bool) preg_match('/^[A-Za-z0-9\-]{8,25}$/', $clean),
            default  => strlen($clean) >= 8 && strlen($clean) <= 25,
        };
    }

    /**
     * Validate NPWP / Tax ID length and format.
     */
    public static function validateNpwp(?string $npwp, string $country = 'ID'): bool
    {
        if (empty($npwp)) {
            return true; // Optional field
        }

        $raw = trim((string) $npwp);

        return match ($country) {
            'ID' => (function () use ($raw) {
                // Indonesia: cleaned digits must be exactly 15 (old) or 16 (new/NIK format)
                $digits = preg_replace('/[^0-9]/', '', $raw);
                return in_array(strlen($digits), [15, 16], true);
            })(),
            'JP' => (function () use ($raw) {
                // Japan: 13 digits or T followed by 13 digits (14 chars)
                $clean = preg_replace('/[^A-Za-z0-9]/', '', $raw);
                return (bool) preg_match('/^(T)?[0-9]{13}$/i', $clean);
            })(),
            'CN' => (function () use ($raw) {
                // China: 15 to 20 alphanumeric
                $clean = preg_replace('/[^A-Za-z0-9]/', '', $raw);
                return (bool) preg_match('/^[0-9A-Za-z]{15,20}$/', $clean);
            })(),
            'GLOBAL' => (bool) preg_match('/^[A-Za-z0-9\-]{8,25}$/', $raw),
            default  => strlen($raw) >= 8 && strlen($raw) <= 25,
        };
    }
}
