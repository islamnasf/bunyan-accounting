<?php

use Illuminate\Support\Carbon;

if (! function_exists('money')) {
    function money($value, bool $withCurrency = true): string
    {
        $value = (float) $value;
        $formatted = number_format($value, 2, '.', ',');

        if (! $withCurrency) {
            return $formatted;
        }

        return app()->getLocale() === 'ar' ? $formatted."\u{00A0}ج.م" : 'EGP'."\u{00A0}".$formatted;
    }
}

if (! function_exists('num')) {
    function num($value, int $decimals = 0): string
    {
        return number_format((float) $value, $decimals, '.', ',');
    }
}

if (! function_exists('ddate')) {
    function ddate($date, string $format = 'd/m/Y'): string
    {
        if (! $date) {
            return '-';
        }

        return Carbon::parse($date)->format($format);
    }
}

if (! function_exists('month_name')) {
    function month_name(int $month): string
    {
        $ar = [1 => 'يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو', 'أغسطس', 'سبتمبر', 'أكتوبر', 'نوفمبر', 'ديسمبر'];
        $en = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        return app()->getLocale() === 'ar' ? $ar[$month] : $en[$month];
    }
}
