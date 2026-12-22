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

        return CarbonImmutable::parse($date)->locale($locale)->isoFormat($locale === 'zh' ? 'LL' : 'D MMMM YYYY');
    }
}
