{{-- Popup version, as text or as an image. The student area has its own popup. --}}
@php($notice = str_starts_with((string) route_base(), 'student.') ? null : $content->notice('popup'))
@if($notice)
    @php($image = ($notice['format'] ?? 'text') === 'image' ? ((app()->getLocale() === 'bn' ? $notice['image_bn'] ?? null : null) ?? $notice['image'] ?? null) : null)
    <dialog data-autoopen="{{ $notice['id'] }}" @if($image) aria-label="{{ $notice['title'] ?? $notice['text'] }}" @else aria-labelledby="popup-title" @endif class="m-auto w-[min(30rem,calc(100vw-2rem))] max-h-[calc(100dvh-2rem)] rounded-lg bg-white p-0 text-ink shadow-float" x-data="notice(@js((string) $notice['id']))" @close="close">
        @if($image)
            <img src="{{ asset($image) }}" alt="{{ $notice['text'] }}" class="max-h-[calc(100dvh-8rem)] w-full object-contain">
            <div class="flex flex-wrap gap-3 p-4">
                @if($notice['route'] && ! empty($notice['link']))<x-button :href="lroute($notice['route'])" class="grow">{{ $notice['link'] }}</x-button>@endif
                <button type="button" class="btn btn-outline grow" data-close>{{ __('ui.close') }}</button>
            </div>
        @else
            <div class="p-6 sm:p-8">
                <x-icon name="triangle-alert" @class(['size-9', 'text-error' => $notice['style'] === 'urgent', 'text-runway' => $notice['style'] !== 'urgent']) />
                <h2 id="popup-title" class="mt-4 text-2xl!">{{ $notice['title'] }}</h2>
                <p class="mt-3 text-slate">{{ $notice['text'] }}</p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="button" class="btn btn-primary" data-close>{{ __('ui.close') }}</button>
                    @if($notice['route'] && ! empty($notice['link']))<x-button variant="outline" :href="lroute($notice['route'])">{{ $notice['link'] }}</x-button>@endif
                </div>
            </div>
        @endif
    </dialog>
@endif
