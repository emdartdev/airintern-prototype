{{-- Admin-controlled announcement, as text or as an image. Renders nothing at all when there is no active notice. --}}
@php($notice = $content->notice('bar'))
@if($notice)
    @php($image = ($notice['format'] ?? 'text') === 'image' ? ((app()->getLocale() === 'bn' ? $notice['image_bn'] ?? null : null) ?? $notice['image'] ?? null) : null)
    <aside aria-label="{{ __('ui.notice.label') }}" class="notice-{{ $notice['style'] }} no-print" x-data="notice(@js((string) $notice['id']))" x-show="open">
        @if($image)
            <div class="relative"><{{ $notice['route'] ? 'a href='.lroute($notice['route']) : 'div' }} class="block"><img src="{{ asset($image) }}" alt="{{ $notice['text'] }}" class="h-16 w-full object-cover sm:h-24"></{{ $notice['route'] ? 'a' : 'div' }}>
                @if($notice['closable'])<button type="button" @click="close" class="absolute end-2 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full bg-ink text-white" aria-label="{{ __('ui.notice.close') }}"><x-icon name="x" /></button>@endif</div>
        @else
            <div class="wrap flex items-center gap-3 py-1">
                <x-icon :name="['info' => 'info', 'offer' => 'tag', 'urgent' => 'triangle-alert'][$notice['style']]" class="size-5 max-sm:hidden" />
                <p class="grow py-1.5 text-sm leading-snug">
                    {{ $notice['text'] }}
                    @if($notice['route'] && ! empty($notice['link']))<a class="whitespace-nowrap font-bold underline underline-offset-4 sm:ms-2" href="{{ lroute($notice['route']) }}">{{ $notice['link'] }}</a>@endif
                </p>
                @if($notice['closable'])<button type="button" @click="close" class="-me-3 grid size-11 shrink-0 place-items-center" aria-label="{{ __('ui.notice.close') }}"><x-icon name="x" /></button>@endif
            </div>
        @endif
    </aside>
@endif
