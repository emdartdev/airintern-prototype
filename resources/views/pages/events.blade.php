<x-layout :title="__('pages.events.index')" :description="__('catalog.events.lead')">
    <div class="wrap pb-section pt-10 lg:pt-16">
        <h1 class="text-h2! lg:text-6xl!">{{ __('pages.events.index') }}</h1><p class="lead mt-3 text-slate">{{ __('catalog.events.lead') }}</p>
        <nav class="mt-8 flex gap-8 border-b border-line" aria-label="{{ __('pages.events.index') }}">
            @foreach(['upcoming', 'past'] as $t)<a href="{{ lroute('events.index', $t === 'past' ? ['show' => 'past'] : []) }}" @if($t === $tab) aria-current="page" @endif class="-mb-px flex min-h-12 items-center border-b-4 border-transparent text-lg aria-[current]:border-runway aria-[current]:font-bold">{{ __("catalog.events.$t") }}</a>@endforeach
        </nav>
        @if($events->isEmpty())
            <div class="py-16"><p class="text-xl font-bold">{{ __('catalog.events.none') }}</p><x-go :href="lroute('events.index', ['show' => 'past'])">{{ __('catalog.events.watch') }}</x-go></div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                @foreach($events as $event)
                    <article class="flex flex-col overflow-hidden rounded-lg border border-line bg-white">
                        <x-thumb :thumb="$event['thumb']" />
                        <div class="flex gap-5 p-6"><x-date-block :date="$event['date']" />
                            <div><p class="flex flex-wrap gap-x-4 text-sm text-slate"><span class="flex items-center gap-1.5"><x-icon :name="$event['type'] === 'online' ? 'monitor' : 'map-pin'" class="size-4" />{{ __('catalog.events.'.$event['type']) }}</span><span>{{ digits($event['date']->isoFormat('HH:mm')) }}, {{ __('catalog.events.tz') }}</span></p>
                                <h2 class="mt-2 text-xl!">{{ $event['title'] }}</h2><p class="mt-2 text-slate">{{ $event['summary'] }}</p></div></div>
                        <div class="mt-auto flex flex-wrap items-center justify-between gap-3 border-t-2 border-dashed border-line px-6 py-4">
                            @if($tab === 'upcoming')
                                <p>@if($event['price'])<x-price :amount="$event['price']" />@else<strong>{{ __('catalog.free') }}</strong>@endif <span @class(['ms-3 text-sm', 'text-slate' => $event['seats'], 'font-bold text-warning' => ! $event['seats']])>{{ tcount('catalog.events.seats', $event['seats']) }}</span></p>
                                <x-button :variant="$event['seats'] ? 'primary' : 'outline'" :href="lroute('events.show', $event['slug'])">{{ $event['seats'] ? __('catalog.events.register') : __('catalog.events.about') }}</x-button>
                            @else
                                <p class="text-sm text-slate">{{ $event['team']['name'] }}</p>
                                <x-button variant="outline" :href="lroute('events.show', $event['slug'])">@if($event['recording'])<x-icon name="play" />{{ __('catalog.events.watch') }}@else{{ __('catalog.events.about') }}@endif</x-button>
                            @endif
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</x-layout>
