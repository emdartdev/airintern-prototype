{{-- Demo video. The thumbnail loads first; the player loads only after a click. --}}
@props(['item', 'label' => null])
@php($demo = $item['demo'])
@if($demo)
    <div x-data="{ on: false }" {{ $attributes }}>
        <button type="button" @click="on = true; $refs.box.showModal()" class="group relative block w-full -outline-offset-4!" aria-label="{{ __('catalog.demo.watch').': '.$item['title'] }}">
            <x-thumb :thumb="[...$item['thumb'], 'image' => $demo['poster'] ?? $item['thumb']['image']]" :code="false" eager />
            <span class="absolute inset-0 grid place-items-center"><span class="flex items-center gap-2 rounded-md bg-white px-4 py-2.5 font-bold text-ink shadow-float group-hover:bg-sign"><x-icon name="play" />{{ $label ?? __('catalog.demo.watch') }}</span></span>
        </button>
        <dialog x-ref="box" @close="on = false" aria-label="{{ __('catalog.demo.label').': '.$item['title'] }}" class="m-auto w-[min(60rem,calc(100vw-2rem))] rounded-lg bg-white p-0 text-ink">
            <div class="flex items-center justify-between gap-4 py-2 ps-5 pe-2"><h2 class="text-lg!">{{ $item['title'] }}</h2><button type="button" data-close class="grid size-11 shrink-0 place-items-center" aria-label="{{ __('ui.close') }}"><x-icon name="x" /></button></div>
            <div class="on-ink grid aspect-video place-items-center bg-ink-deep text-center">
                @if($demo['embed'])
                    <template x-if="on">@if($demo['embed']['kind'] === 'frame')<iframe src="{{ $demo['embed']['src'] }}" title="{{ __('catalog.demo.label').': '.$item['title'] }}" allow="autoplay; encrypted-media; fullscreen" allowfullscreen referrerpolicy="strict-origin-when-cross-origin" class="size-full"></iframe>@else<video src="{{ $demo['embed']['src'] }}" controls autoplay playsinline class="size-full"></video>@endif</template>
                @else<p class="max-w-prose p-6">{{ __('catalog.demo.sample') }}</p>@endif
            </div>
        </dialog>
    </div>
@endif
