{{-- Thumbnail, 16:9. Shows the uploaded image, or a drawing until there is one. --}}
@props(['thumb', 'alt' => '', 'code' => true, 'eager' => false])
<span {{ $attributes->class(['thumb', 'tone-'.$thumb['tone'] => ! $thumb['image']]) }}>
    @if($thumb['image'])<img src="{{ asset($thumb['image']) }}" alt="{{ $alt }}" width="1280" height="720" @unless($eager) loading="lazy" @endunless decoding="async">
    @else{!! file_get_contents(resource_path("svg/thumbs/{$thumb['art']}.svg")) !!}@endif
    @if($code && $thumb['code'])<span lang="en" class="code thumb-code">{{ $thumb['code'] }}</span>@endif
</span>
