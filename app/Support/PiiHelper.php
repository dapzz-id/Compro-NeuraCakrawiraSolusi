<?php

namespace App\Support;

class PiiHelper
{
    /**
     * Mask NIK according to UU PDP (e.g. 3171********0001)
     */
    public static function maskNik(?string $nik): string
    {
        if (empty($nik)) {
            return '';
        }

        $clean = preg_replace('/[^0-9]/', '', (string) $nik);
        $len = strlen($clean);

        if ($len < 8) {
            return str_repeat('*', $len);
        }

        $start = substr($clean, 0, 4);
        $end = substr($clean, -4);
        $asterisks = str_repeat('*', max(4, $len - 8));

        return $start . $asterisks . $end;
    }

    /**
     * Mask NPWP according to UU PDP (e.g. 01.***.***.*-012.000)
     */
    public static function maskNpwp(?string $npwp): string
    {
        if (empty($npwp)) {
            return '';
        }

        $clean = preg_replace('/[^0-9]/', '', (string) $npwp);
        $len = strlen($clean);

        if ($len < 8) {
            return str_repeat('*', $len);
        }

        if ($len >= 15) {
            // Standard NPWP 15/16 digits: XX.YYY.YYY.Z-AAA.BBB
            $p1 = substr($clean, 0, 2);
            $p2 = substr($clean, -6, 3);
            $p3 = substr($clean, -3, 3);

            return "{$p1}.***.***.*-{$p2}.{$p3}";
        }

        $start = substr($clean, 0, 2);
        $end = substr($clean, -4);
        return "{$start}." . str_repeat('*', max(4, $len - 6)) . "-{$end}";
    }

    /**
     * Mask NIB according to UU PDP (e.g. 1234*****012)
     */
    public static function maskNib(?string $nib): string
    {
        if (empty($nib)) {
            return '';
        }

        $clean = preg_replace('/[^0-9]/', '', (string) $nib);
        $len = strlen($clean);

        if ($len < 7) {
            return str_repeat('*', $len);
        }

        $start = substr($clean, 0, 4);
        $end = substr($clean, -3);
        $asterisks = str_repeat('*', max(3, $len - 7));

        return $start . $asterisks . $end;
    }
}
