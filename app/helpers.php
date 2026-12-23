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

if (! function_exists('embed')) {
    /**
     * Turns a pasted video address into something a page can play.
     * YouTube, Vimeo and Google Drive become a frame, MP4 a video tag. Anything else returns null.
     *
     * @return array{kind: string, src: string}|null
     */
    function embed(?string $url): ?array
    {
        return match (true) {
            ! $url => null,
            (bool) preg_match('~^https://(?:www\.|m\.)?(?:youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/)|youtu\.be/)([\w-]{11})~', $url, $m) => ['kind' => 'frame', 'src' => "https://www.youtube-nocookie.com/embed/$m[1]?rel=0&autoplay=1"],
            (bool) preg_match('~^https://(?:www\.|player\.)?vimeo\.com/(?:video/)?(\d+)~', $url, $m) => ['kind' => 'frame', 'src' => "https://player.vimeo.com/video/$m[1]?autoplay=1"],
            (bool) preg_match('~^https://drive\.google\.com/file/d/([\w-]+)~', $url, $m) => ['kind' => 'frame', 'src' => "https://drive.google.com/file/d/$m[1]/preview"],
            (bool) preg_match('~^https://[^\s"<>]+\.(mp4|webm)(\?[^\s"<>]*)?$~i', $url) => ['kind' => 'file', 'src' => $url],
            default => null,
        };
    }
}

if (! function_exists('meeting_name')) {
    /** "Zoom", "Google Meet" or null, from a meeting link. */
    function meeting_name(?string $url): ?string
    {
        $host = (string) parse_url((string) $url, PHP_URL_HOST);

        return match (true) {
            (bool) preg_match('/(^|\.)zoom\.us$/', $host) => 'Zoom',
            $host === 'meet.google.com' => 'Google Meet',
            default => null,
        };
    }
}
