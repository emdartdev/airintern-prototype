{{-- A course as one line of a list: thumbnail, title, facts, price. --}}
@props(['course'])
<li {{ $attributes->class('border-t border-line last:border-b') }}>
    <a href="{{ $course['url'] }}" class="group grid grid-cols-[auto_1fr] gap-x-4 gap-y-1 py-5 sm:grid-cols-[auto_1fr_auto] sm:items-center">
        <x-thumb :thumb="$course['thumb']" :code="false" class="w-24 self-start sm:w-40" />
        <span class="min-w-0">
            <span class="block text-lg font-bold leading-snug group-hover:text-runway group-hover:underline">{{ $course['title'] }}</span>
            <span class="mt-1 block text-sm text-slate">{{ $course['summary'] }}</span>
            <span class="mt-2 flex flex-wrap gap-x-4 text-sm text-slate">
                <span>{{ __('ui.format.'.$course['format']) }}</span><span>{{ tcount('ui.weeks', $course['weeks']) }}</span><span>{{ __('ui.level.'.$course['level']) }}</span>
            </span>
        </span>
        <x-price :amount="$course['price']" class="col-start-2 justify-self-start text-lg sm:col-start-3 sm:ps-4 sm:text-xl" />
    </a>
</li>
