{{-- Placeholder that states which photo belongs here and its size. --}}
@props(['what', 'size', 'ratio' => '4/3'])
<div {{ $attributes->class('ph') }} style="aspect-ratio: {{ $ratio }}">
    <div class="grid justify-items-center gap-2">
        <x-icon name="image" class="size-7" />
        <p>{{ __('ui.photo', ['what' => $what]) }}</p>
        <p>{{ __('ui.photo_size', ['size' => "\u{2066}$size px\u{2069}"]) }}</p>
    </div>
</div>
