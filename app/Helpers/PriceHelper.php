<?php

namespace App\Helpers;

class PriceHelper
{
    /**
     * Format harga dengan pemisah ribuan
     * 
     * @param int|float $price
     * @param string $currency
     * @return string
     */
    public static function format($price, $currency = 'Rp')
    {
        $formatted = number_format($price, 0, ',', '.');
        return $currency . ' ' . $formatted;
    }

    /**
     * Format harga tanpa currency
     * 
     * @param int|float $price
     * @return string
     */
    public static function formatNumber($price)
    {
        return number_format($price, 0, ',', '.');
    }
}
