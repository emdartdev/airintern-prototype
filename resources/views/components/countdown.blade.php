{{-- Time left until a real, fixed date. Values are printed by the server first. --}}
@props(['ends'])
@php
    $s = max(0, (int) now()->diffInSeconds($ends));
    $two = fn ($n) => $n < 10 ? num(0).num($n) : num($n);
    $parts = ['d' => [intdiv($s, 86400), 'days'], 'h' => [intdiv($s, 3600) % 24, 'hours'], 'm' => [intdiv($s, 60) % 60, 'minutes'], 's' => [$s % 60, 'seconds']];
@endphp
<div role="timer" aria-label="{{ __('home.campaign.left') }}" x-data="countdown({{ $ends->getTimestampMs() }})" {{ $attributes->class('grid grid-cols-4 gap-px overflow-hidden rounded-md bg-ink-line') }}>
    @foreach($parts as $unit => [$value, $label])
        <div class="bg-ink px-1 py-3 text-center text-white">
            <span class="block text-3xl font-extrabold leading-none tabular-nums" x-text="part('{{ $unit }}')">{{ $two($value) }}</span>
            <span class="mt-1 block text-sm text-ink-muted">{{ __("home.campaign.$label") }}</span>
        </div>
    @endforeach
</div>
