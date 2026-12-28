<?php

namespace App\Support;

use Carbon\CarbonInterface;

final class Bengali
{
    /** @var array<string, string> */
    private const DIGITS = [
        '0' => '০', '1' => '১', '2' => '২', '3' => '৩', '4' => '৪',
        '5' => '৫', '6' => '৬', '7' => '৭', '8' => '৮', '9' => '৯',
    ];

    /** @var array<int, string> */
    private const MONTHS = [
        1 => 'জানুয়ারি',
        2 => 'ফেব্রুয়ারি',
        3 => 'মার্চ',
        4 => 'এপ্রিল',
        5 => 'মে',
        6 => 'জুন',
        7 => 'জুলাই',
        8 => 'আগস্ট',
        9 => 'সেপ্টেম্বর',
        10 => 'অক্টোবর',
        11 => 'নভেম্বর',
        12 => 'ডিসেম্বর',
    ];

    private static function isBangla(): bool
    {
        return app()->getLocale() !== 'en';
    }

    public static function num(int|float|string|null $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        if (! self::isBangla()) {
            return strtr((string) $value, array_flip(self::DIGITS));
        }

        return strtr((string) $value, self::DIGITS);
    }

    public static function taka(int|float|null $amount): string
    {
        if ($amount === null) {
            return __('উল্লেখ করা হয়নি');
        }

        if (! self::isBangla()) {
            return 'Tk '.self::num(number_format((float) $amount));
        }

        return self::num(number_format((float) $amount)).' টাকা';
    }

    public static function date(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        if (! self::isBangla()) {
            return $date->format('j M Y');
        }

        return self::num($date->day).' '.self::MONTHS[$date->month].' '.self::num($date->year);
    }

    public static function time(?CarbonInterface $date): string
    {
        if ($date === null) {
            return '';
        }

        if (! self::isBangla()) {
            return $date->format('g:i A');
        }

        $period = match (true) {
            $date->hour < 4 => 'রাত',
            $date->hour < 6 => 'ভোর',
            $date->hour < 12 => 'সকাল',
            $date->hour < 16 => 'দুপুর',
            $date->hour < 18 => 'বিকাল',
            $date->hour < 20 => 'সন্ধ্যা',
            default => 'রাত',
        };

        return $period.' '.self::num($date->format('g:i'));
    }

    public static function height(?int $centimeters): string
    {
        if ($centimeters === null) {
            return __('উল্লেখ করা হয়নি');
        }

        if (! self::isBangla()) {
            return self::num($centimeters).' cm';
        }

        return self::num($centimeters).' সে.মি.';
    }
}
