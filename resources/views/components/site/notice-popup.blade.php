{{-- Popup version, for important notices only. --}}
@php($notice = $content->notice('popup'))
@if($notice)
    @php($l = app()->getLocale())
    <dialog data-autoopen aria-labelledby="popup-title" class="m-auto w-[min(30rem,calc(100vw-2rem))] rounded-lg bg-white p-0 text-ink shadow-float" x-data="notice({{ $notice['id'] }})" @close="close">
        <div class="p-6 sm:p-8">
            <x-icon name="triangle-alert" @class(['size-9', 'text-error' => $notice['style'] === 'urgent', 'text-runway' => $notice['style'] !== 'urgent']) />
            <h2 id="popup-title" class="mt-4 text-2xl!">{{ $notice['title'][$l] }}</h2>
            <p class="mt-3 text-slate">{{ $notice['text'][$l] }}</p>
            <div class="mt-6 flex flex-wrap gap-3">
                <button type="button" class="btn btn-primary" data-close>{{ __('ui.close') }}</button>
                @if($notice['route'])<x-button variant="outline" :href="lroute($notice['route'])">{{ $notice['link'][$l] }}</x-button>@endif
            </div>
        </div>
    </dialog>
@endif
