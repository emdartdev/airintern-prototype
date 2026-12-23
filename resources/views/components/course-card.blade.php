{{-- A course as a card: thumbnail, title, facts, price. The whole card is one link. --}}
@props(['course', 'eager' => false])
<li {{ $attributes->class('flex') }}>
    <a href="{{ $course['url'] }}" class="group flex w-full flex-col overflow-hidden rounded-lg border border-line bg-white hover:border-runway">
        <x-thumb :thumb="$course['thumb']" :eager="$eager" />
        <span class="flex grow flex-col p-5">
            <span class="block text-xl font-bold leading-snug group-hover:text-runway group-hover:underline" style="font-family: var(--font-head)">{{ $course['title'] }}</span>
            <span class="mt-2 line-clamp-2 text-sm text-slate">{{ $course['summary'] }}</span>
            <span class="mt-3 mb-5 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                <span class="flex items-center gap-1.5"><x-icon :name="$course['format'] === 'recorded' ? 'monitor-play' : 'video'" class="size-4 text-runway" />{{ __('ui.format.'.$course['format']) }}</span>
                <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4 text-runway" />{{ tcount('ui.weeks', $course['weeks']) }}</span>
                <span class="flex items-center gap-1.5"><x-icon name="chart-line" class="size-4 text-runway" />{{ __('ui.level.'.$course['level']) }}</span>
            </span>
            <span class="mt-auto flex items-center justify-between gap-3 border-t border-line pt-4"><x-price :amount="$course['price']" class="text-2xl" /><span class="flex items-center gap-1 font-bold text-runway">{{ __('ui.view_course') }}<x-icon name="arrow-right" flip class="size-5" /></span></span>
        </span>
    </a>
</li>
