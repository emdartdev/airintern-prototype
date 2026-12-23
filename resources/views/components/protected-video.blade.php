{{-- A recorded class. No full screen inside the frame, because that would leave the marks behind; our own button keeps them. --}}
@props(['url', 'title', 'thumb' => null])
@php($video = embed($url))
<div x-data="{ on: false }" @guard-stop.window="on = false" {{ $attributes->class('protected on-ink relative grid aspect-video place-items-center overflow-hidden bg-ink-deep') }}>
    @if($thumb)<x-thumb :thumb="$thumb" :code="false" class="absolute! inset-0 opacity-40" x-show="!on" />@endif
    @if($url && ! $video)<div class="relative p-6 text-center"><p>{{ __('student.player.outside') }}</p><a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="btn btn-primary mt-3"><x-icon name="external-link" />{{ __('student.live.watch') }}</a></div>
    @else
        <button type="button" x-show="!on" @click="on = true" class="relative grid size-18 place-items-center rounded-full bg-sign text-ink hover:bg-sign-press" aria-label="{{ __('student.player.play') }}"><x-icon name="play" class="size-8" /></button>
        <template x-if="on"><div class="absolute inset-0 grid place-items-center">
            @if(! $video)<p class="p-6 text-center text-ink-muted">{{ __('student.player.video') }}</p>
            @elseif($video['kind'] === 'frame')<iframe src="{{ $video['src'] }}" title="{{ $title }}" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin" class="size-full"></iframe>
            @else<video src="{{ $video['src'] }}" controls autoplay playsinline disablepictureinpicture controlslist="nodownload nofullscreen noremoteplayback" class="size-full"></video>@endif
        </div></template>
    @endif
    <x-watermark />
</div>
