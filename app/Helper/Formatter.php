<?php

if (!function_exists('rupiahShort')) {
    function rupiahShort($nominal) {
        if ($nominal >= 1_000_000_000) {
            return 'Rp. ' . rtrim(rtrim(number_format($nominal / 1_000_000_000, 1, ',', '.'), '0'), ',') . 'M';
        }

        if ($nominal >= 1_000_000) {
            return 'Rp. ' . rtrim(rtrim(number_format($nominal / 1_000_000, 1, ',', '.'), '0'), ',') . 'JT';
        }

        if ($nominal >= 1_000) {
            return 'Rp. ' . rtrim(rtrim(number_format($nominal / 1_000, 1, ',', '.'), '0'), ',') . 'K';
        }

        return 'Rp. ' . number_format($nominal, 0, ',', '.');
    }
}

if(!function_exists('rupiahShortNoDecimal')) {
    function rupiahShortNoDecimal($nominal) {
        if ($nominal >= 1_000_000_000) return 'Rp. ' . floor($nominal / 1_000_000_000) . 'M';
        if ($nominal >= 1_000_000)     return 'Rp. ' . floor($nominal / 1_000_000) . 'JT';
        if ($nominal >= 1_000)         return 'Rp. ' . floor($nominal / 1_000) . 'K';

        return 'Rp.' . number_format($nominal, 0, ',', '.');
    }

}

if (!function_exists('rupiahFormatter')) {
    function rupiahFormatter($nominal, bool $withRp = true)
    {
        if ($nominal === null) {
            return $withRp ? 'Rp. 0' : '0';
        }

        $formatted = number_format($nominal, 0, ',', '.');

        return $withRp ? 'Rp. ' . $formatted : $formatted;
    }
}
