<?php

namespace App\Support;

class Rupiah
{
    public static function format(int|float|null $amount): string
    {
        $amount = (int) round($amount ?? 0);
        $sign = $amount < 0 ? '-' : '';

        return $sign.'Rp '.number_format(abs($amount), 0, ',', '.');
    }
}
