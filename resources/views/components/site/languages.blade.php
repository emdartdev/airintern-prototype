{{-- Same page in the other languages. Each name in its own script, no flags. --}}
@php
    $base = route_base() ?? 'home';
    $params = Route::current()?->parameters() ?? [];
@endphp
@foreach(\Illuminate\Support\Arr::except(config('academy.locales'), session('admin.settings.hidden', [])) as $code => $l)
    <a href="{{ lroute($base, $params, $code) }}" lang="{{ $l['html'] }}" dir="{{ $l['dir'] }}" hreflang="{{ $l['html'] }}" @if($code === app()->getLocale()) aria-current="true" @endif {{ $attributes }}>{{ $l['label'] }}</a>
@endforeach
