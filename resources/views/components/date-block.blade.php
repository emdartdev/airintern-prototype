@props(['date'])
<time datetime="{{ $date->toIso8601String() }}" {{ $attributes->class('grid w-20 shrink-0 justify-items-center self-start rounded-md border-2 border-ink bg-white py-2 text-center leading-none') }}>
    <span class="text-4xl font-extrabold">{{ num($date->day) }}</span><span class="mt-1.5 text-sm">{{ $date->locale(app()->getLocale())->isoFormat('MMM') }}</span>
</time>
