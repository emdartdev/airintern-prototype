<?php

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Route;

if (! function_exists('lroute')) {
    /**
     * Localised named route. lroute('courses.show', 'x') resolves to the
     * current language, for example the route named "bn.courses.show".
     */
    function lroute(string $name, mixed $params = [], ?string $locale = null): string
    {
        $locale ??= app()->getLocale();

        return route($locale === 'en' ? $name : "$locale.$name", $params);
    }
}

if (! function_exists('route_base')) {
    /** Current route name without its language prefix. */
    function route_base(): ?string
    {
        $name = Route::currentRouteName();

        return $name ? preg_replace('/^(bn|ar|zh)\./', '', $name) : null;
    }
}

if (! function_exists('num')) {
    /** Number in the digits and grouping of the current language. */
    function num(int|float $value): string
    {
        // Bangla uses Bangla digits. Arabic keeps Western digits, as codes do.
        $locale = app()->getLocale() === 'bn' ? 'bn_BD' : 'en_US';

        return (new NumberFormatter($locale, NumberFormatter::DECIMAL))->format($value);
    }
}

if (! function_exists('tcount')) {
    /** Translated count, for example tcount('ui.weeks', 8). */
    function tcount(string $key, int $count): string
    {
        return trans_choice($key, $count, ['n' => num($count)]);
    }
}

if (! function_exists('ldate')) {
    /** Date in the current language, for example 31 January 2027. */
    function ldate(string|DateTimeInterface $date): string
    {
        $locale = app()->getLocale();

        return digits(CarbonImmutable::parse($date)->locale($locale)->isoFormat($locale === 'zh' ? 'LL' : 'D MMMM YYYY'));
    }
}

if (! function_exists('t4')) {
    /** Sample text in four languages. Arabic and Chinese may be left out for long content; English is shown instead. */
    function t4(string $en, string $bn, ?string $ar = null, ?string $zh = null): array
    {
        return array_filter(['en' => $en, 'bn' => $bn, 'ar' => $ar, 'zh' => $zh]);
    }
}

if (! function_exists('taka')) {
    /** A price inside a sentence. The invisible marks keep ৳ before the number in Arabic. */
    function taka(int|float $amount): string
    {
        return "\u{2066}৳".num(round($amount))."\u{2069}";
    }
}

if (! function_exists('digits')) {
    /** Text with its digits in the current language. Not for codes or phone numbers. */
    function digits(string $text): string
    {
        return app()->getLocale() === 'bn' ? strtr($text, ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯']) : $text;
    }
}
