<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Opens the site in the visitor's language on the first visit, from the country of their IP address.
 * After that their own choice wins: it is remembered whenever they move around inside the site.
 * Only addresses without a language prefix redirect, so a shared /bn link always stays Bangla.
 */
class ChooseLanguage
{
    private const COOKIE = 'tka_language';

    public function handle(Request $request, Closure $next)
    {
        $name = (string) $request->route()?->getName();
        if (! $request->isMethod('GET') || $name === '' || preg_match('/^(prototype|storage)\./', $name) || ! config('academy.auto_language')) {
            return $next($request);
        }

        $here = preg_match('/^(bn|ar|zh)\./', $name, $m) ? $m[1] : 'en';
        $inside = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST) === $request->getHost();
        $test = $request->query('country'); // PROTOTYPE ONLY: ?country=BD acts like a first visit from there
        $country = strtoupper((string) ($test ?: $request->headers->get(config('academy.country_header'))));
        $want = ($test ? null : $request->cookie(self::COOKIE)) ?? config("academy.country_language.$country", 'en');

        $bot = preg_match('/bot|crawl|spider|slurp|facebookexternalhit|preview/i', (string) $request->userAgent());
        if ($here === 'en' && $want !== 'en' && ($test || ! $inside) && ! $bot && ! in_array($want, session('admin.settings.hidden', []), true)) {
            return redirect(lroute($name, [...$request->route()->parameters(), ...$request->except('country')], $want))
                ->withCookie(cookie()->forever(self::COOKIE, $want))->header('Cache-Control', 'no-store')->header('Vary', config('academy.country_header').', Cookie');
        }

        $response = $next($request);
        if ($inside && $request->cookie(self::COOKIE) !== $here) {
            $response->headers->setCookie(cookie()->forever(self::COOKIE, $here));
        }

        return $response;
    }
}
