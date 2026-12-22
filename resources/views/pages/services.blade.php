@php([$main, $rest] = [$services[0], array_slice($services, 1)])
<x-layout :title="__('pages.services.index')" :description="__('info.services.lead')">
    <div class="wrap pt-10 lg:pt-16"><h1 class="max-w-4xl text-h2! lg:text-6xl!">{{ __('home.services.title') }}</h1><p class="lead mt-4 text-slate">{{ __('info.services.lead') }}</p></div>
    <div class="wrap mt-10"><a href="{{ lroute('services.show', $main) }}" class="on-ink group grid gap-8 rounded-lg p-6 sm:p-10 lg:grid-cols-[1.2fr_1fr] lg:gap-16">
        <span><span class="block text-h2 font-extrabold leading-tight group-hover:underline" style="font-family: var(--font-head)">{{ __("home.services.items.$main.title") }}</span><span class="mt-4 flex items-center gap-3 font-bold text-sign">{{ __('info.services.quote') }}<x-icon name="arrow-right" flip /></span></span>
        <ul class="divide-y divide-ink-line">@foreach($content->serviceDetail($main) as $line)<li class="flex gap-4 py-3.5 text-lg"><x-icon name="check" class="mt-1 text-sign" />{{ $line }}</li>@endforeach</ul>
    </a></div>
    <ul class="wrap grid gap-x-12 pb-section pt-6 md:grid-cols-2">@foreach($rest as $s)<li class="border-b border-line"><a href="{{ lroute('services.show', $s) }}" class="group flex items-start gap-5 py-7"><span class="grow"><span class="block text-2xl font-bold leading-snug group-hover:text-runway group-hover:underline">{{ __("home.services.items.$s.title") }}</span><span class="mt-1 block text-slate">{{ __("home.services.items.$s.body") }}</span></span><x-icon name="arrow-right" flip class="mt-1.5 size-6 text-runway" /></a></li>@endforeach</ul>
</x-layout>
