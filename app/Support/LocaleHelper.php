<?php

namespace App\Support;

use NumberFormatter;

class LocaleHelper
{
    /**
     * Cache NumberFormatter instances for performance.
     *
     * @var array<string, NumberFormatter>
     */
    protected static array $formatters = [];

    /**
     * Format a number according to the active or specified locale.
     * - 'zh_CN' / 'zh': Formats using Hanzi (〇, 一, 二, 十, 百, etc.)
     * - 'ja': Formats using Kanji numerals (〇, 一, 二, 十, 百, etc.)
     * - default: Formats standard Arabic numerals (0, 1, 2, 10, etc.)
     */
    public static function formatNumber(int|float|string|null $number, ?string $locale = null): string
    {
        if ($number === null || $number === '') {
            $number = 0;
        }

        $intVal = (int) $number;
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'zh_CN' || str_starts_with($locale, 'zh')) {
            return self::toHanzi($intVal);
        }

        if ($locale === 'ja') {
            return self::toKanji($intVal);
        }

        return (string) $intVal;
    }

    /**
     * Convert integer to Chinese Hanzi numerals.
     */
    public static function toHanzi(int $number): string
    {
        if (class_exists(NumberFormatter::class)) {
            if (!isset(self::$formatters['zh_CN'])) {
                self::$formatters['zh_CN'] = new NumberFormatter('zh_CN', NumberFormatter::SPELLOUT);
            }
            $formatted = self::$formatters['zh_CN']->format($number);
            if ($formatted !== false && $formatted !== null) {
                return $formatted;
            }
        }

        return self::fallbackConverter($number);
    }

    /**
     * Convert integer to Japanese Kanji numerals.
     */
    public static function toKanji(int $number): string
    {
        if (class_exists(NumberFormatter::class)) {
            if (!isset(self::$formatters['ja'])) {
                self::$formatters['ja'] = new NumberFormatter('ja', NumberFormatter::SPELLOUT);
            }
            $formatted = self::$formatters['ja']->format($number);
            if ($formatted !== false && $formatted !== null) {
                return $formatted;
            }
        }

        return self::fallbackConverter($number);
    }

    /**
     * Fallback converter for numbers when intl is not installed.
     */
    protected static function fallbackConverter(int $n): string
    {
        $digits = ['〇', '一', '二', '三', '四', '五', '六', '七', '八', '九'];
        if ($n >= 0 && $n <= 9) {
            return $digits[$n];
        }

        if ($n < 20) {
            return '十' . ($n % 10 > 0 ? $digits[$n % 10] : '');
        }

        if ($n < 100) {
            $tens = intdiv($n, 10);
            $units = $n % 10;
            return $digits[$tens] . '十' . ($units > 0 ? $digits[$units] : '');
        }

        if ($n < 1000) {
            $hundreds = intdiv($n, 100);
            $rem = $n % 100;
            $res = ($hundreds === 1 ? '百' : $digits[$hundreds] . '百');
            if ($rem > 0) {
                if ($rem < 10) {
                    $res .= '〇' . $digits[$rem];
                } else {
                    $res .= self::fallbackConverter($rem);
                }
            }
            return $res;
        }

        return (string) $n;
    }
}
