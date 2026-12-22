{{-- variant: primary (one per view, the next step) | outline --}}
@props(['href' => null, 'variant' => 'primary', 'arrow' => false])
@php($tag = $href ? 'a' : 'button')
<{{ $tag }} @if($href) href="{{ $href }}" @else type="{{ $attributes->get('type', 'button') }}" @endif {{ $attributes->except('type')->class(['btn', "btn-$variant"]) }}>
    {{ $slot }}
    @if($arrow)<x-icon name="arrow-right" flip />@endif
</{{ $tag }}>
