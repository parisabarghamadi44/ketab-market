<?php

use App\Models\Setting;
use Morilog\Jalali\Jalalian;

if (! function_exists('jalali_date')) {
    function jalali_date($date, $format = 'Y/m/d H:i')
    {
        if (! $date) {
            return '-';
        }

        return Jalalian::fromDateTime($date)->format($format);
    }
}

if (! function_exists('fa_num')) {
    function fa_num(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        return strtr((string) $value, [
            '0' => '۰',
            '1' => '۱',
            '2' => '۲',
            '3' => '۳',
            '4' => '۴',
            '5' => '۵',
            '6' => '۶',
            '7' => '۷',
            '8' => '۸',
            '9' => '۹',
        ]);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (Throwable $e) {
            return $default;
        }
    }
}
