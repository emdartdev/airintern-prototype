@props(['value', 'label', 'mark' => null])
<div role="progressbar" aria-label="{{ $label }}" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100" {{ $attributes->class('relative h-2.5 rounded-full bg-line') }}>
    <span class="absolute inset-y-0 start-0 rounded-full {{ $value >= 95 ? 'bg-success' : 'bg-runway' }}" style="width: {{ $value }}%"></span>
    @if($mark)<span class="absolute -inset-y-1 w-0.5 bg-ink" style="inset-inline-start: {{ $mark }}%"></span>@endif
</div>
