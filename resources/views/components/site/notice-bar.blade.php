{{-- Admin-controlled announcement. Renders nothing at all when there is no active notice. --}}
@php($notice = $content->notice('bar'))
@if($notice)
    @php($l = app()->getLocale())
    <aside aria-label="{{ __('ui.notice.label') }}" class="notice-{{ $notice['style'] }} no-print" x-data="notice({{ $notice['id'] }})" x-show="open">
        <div class="wrap flex items-center gap-3 py-1">
            <x-icon :name="['info' => 'info', 'offer' => 'tag', 'urgent' => 'triangle-alert'][$notice['style']]" class="size-5 max-sm:hidden" />
            <p class="grow py-1.5 text-sm leading-snug">
                {{ $notice['text'][$l] }}
                @if($notice['route'])<a class="whitespace-nowrap font-bold underline underline-offset-4 sm:ms-2" href="{{ lroute($notice['route']) }}">{{ $notice['link'][$l] }}</a>@endif
            </p>
            @if($notice['closable'])
                <button type="button" @click="close" class="-me-3 grid size-11 shrink-0 place-items-center" aria-label="{{ __('ui.notice.close') }}"><x-icon name="x" /></button>
            @endif
        </div>
    </aside>
@endif
