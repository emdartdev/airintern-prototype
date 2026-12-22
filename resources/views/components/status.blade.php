{{-- State label. tone: neutral | info | warning | success | error --}}
@props(['tone' => 'neutral', 'icon' => null])
@php([$box, $default] = ['neutral' => ['bg-line text-ink', 'clock'], 'info' => ['bg-runway-tint text-runway-deep', 'hourglass'], 'warning' => ['bg-warning-tint text-warning', 'triangle-alert'], 'success' => ['bg-success-tint text-success', 'check'], 'error' => ['bg-error-tint text-error', 'circle-x']][$tone])
<span {{ $attributes->class("inline-flex items-center gap-1.5 rounded-sm px-2.5 py-1 text-sm font-bold leading-snug $box") }}><x-icon :name="$icon ?? $default" class="size-4" />{{ $slot }}</span>
