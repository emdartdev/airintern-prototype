{{-- Public page shell. buybar: leave room for the mobile purchase bar. --}}
@props(['title' => null, 'description' => null, 'buybar' => false, 'bare' => false])
@php
    $locale = app()->getLocale();
    $locales = config('academy.locales');
    $here = $locales[$locale];
    $base = route_base();
    $params = Route::current()?->parameters() ?? [];
@endphp
<!DOCTYPE html>
<html lang="{{ $here['html'] }}" dir="{{ $here['dir'] }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "$title | Tiketo Academy" : 'Tiketo Academy' }}</title>
    @if($description)<meta name="description" content="{{ $description }}">@endif
    <meta name="theme-color" content="#0E1B2C">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @if($base && Route::has("bn.$base"))
        @foreach($locales as $code => $l)<link rel="alternate" hreflang="{{ $l['html'] }}" href="{{ lroute($base, $params, $code) }}">
        @endforeach
    @endif
    <link rel="preload" as="font" type="font/woff2" crossorigin href="{{ Vite::asset($locale === 'bn' ? 'node_modules/@fontsource/hind-siliguri/files/hind-siliguri-bengali-700-normal.woff2' : 'node_modules/@fontsource-variable/overpass/files/overpass-latin-wght-normal.woff2') }}">
    @vite(array_filter([$locale === 'en' ? null : "resources/css/fonts-$locale.css", 'resources/css/app.css', 'resources/js/app.js']))
</head>
<body @class(['has-buybar' => $buybar, 'is-admin' => $bare])>
    <a href="#main" class="btn btn-primary fixed start-4 top-2 z-50 -translate-y-24 focus:translate-y-0">{{ __('ui.skip') }}</a>
    @if($bare)
        {{ $slot }}
    @else
        <x-site.notice-bar />
        <x-site.header />
        <main id="main" tabindex="-1" class="outline-none">{{ $slot }}</main>
        <x-site.footer />
        <x-site.contact-buttons />
        <x-site.notice-popup />
    @endif
    <x-prototype.bar />
</body>
</html>
