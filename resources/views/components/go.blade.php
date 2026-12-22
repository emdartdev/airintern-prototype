@props(['href'])
<a href="{{ $href }}" {{ $attributes->class('go') }}>{{ $slot }}<x-icon name="arrow-right" flip /></a>
