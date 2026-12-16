<?php

namespace App\Support;

class Fmt
{
    /** Ringkas: Rp1,45 M, Rp123,75 Jt, Rp950.000 */
    public static function rp(int|float|null $n): string
    {
        if ($n === null) {
            return '-';
        }
        if ($n >= 1e9) {
            return 'Rp'.self::t($n / 1e9).' M';
        }
        if ($n >= 1e6) {
            return 'Rp'.self::t($n / 1e6).' Jt';
        }

        return 'Rp'.number_format($n, 0, ',', '.');
    }

    /** Lengkap: Rp1.826.087 */
    public static function full(int|float|null $n): string
    {
        if ($n === null) {
            return '-';
        }

        return 'Rp'.number_format($n, 0, ',', '.');
    }

    private static function t(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2, ',', '.'), '0'), ',');
    }
}
